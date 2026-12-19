const contactErrorKey = "gohoubi-contact-error";

document.addEventListener("wpcf7invalid", (event) => {
  // 差し替え必要だった
  const errorUrl = new URL(contactUrls.error, window.location.href);
  const normalizePath = (path) => path.replace(/\/+$/, "");

  // エラーページで再送信した場合は、そのページ上でエラーを表示する
  if (normalizePath(window.location.pathname) === normalizePath(errorUrl.pathname)) {
    return;
  }

  const target = event.target;
  const form = target.matches("form.wpcf7-form") ? target : target.querySelector("form.wpcf7-form");

  if (!form) {
    console.warn("お問い合わせフォームを取得できませんでした。");
    return;
  }

  // ページを移動する前に、入力欄の値を取得する
  const fields = Array.from(form.elements).filter((field) => field.matches('input:not([type="hidden"]):not([type="file"]):not([type="submit"]):not([type="button"]):not([type="reset"]), select, textarea') && field.name && !field.disabled);
  const formData = new FormData(form);
  const names = [...new Set(fields.map((field) => field.name))];

  const values = Object.fromEntries(names.map((name) => [name, formData.getAll(name)]));

  // CF7が入力欄にエラー状態を反映してから判定する
  window.setTimeout(() => {
    const missing = fields
      .filter((field) => {
        const invalid = field.closest('.wpcf7-not-valid, [aria-invalid="true"]');
        const empty = values[field.name].every((value) => value.trim() === "");
        return invalid && empty;
      })
      .map((field) => field.name);

    try {
      sessionStorage.setItem(contactErrorKey, JSON.stringify({ values, missing }));
    } catch (error) {
      console.error("お問い合わせの入力内容を保存できませんでした。", error);
      return;
    }

    // URL差し替え
    // 変更後
    window.location.assign(errorUrl.href);
  }, 0);
});

function restoreContactError() {
  const wrapper = document.querySelector("[data-contact-error]");
  if (!wrapper) return;

  let saved;
  try {
    saved = JSON.parse(sessionStorage.getItem(contactErrorKey) ?? "null");
    sessionStorage.removeItem(contactErrorKey);
  } catch {
    return;
  }

  if (!saved) return;

  wrapper.querySelectorAll("input[name], select[name], textarea[name]").forEach((field) => {
    if (!Object.hasOwn(saved.values, field.name)) return;

    const values = saved.values[field.name];
    const customSelect = field.closest(".error-select");
    const trigger = customSelect?.querySelector(".error-select__trigger");
    const highlightTarget = trigger ?? field;

    if (field.type === "checkbox" || field.type === "radio") {
      field.checked = values.includes(field.value);
    } else if (field instanceof HTMLSelectElement && field.multiple) {
      Array.from(field.options).forEach((option) => {
        option.selected = values.includes(option.value);
      });
    } else if (values.length) {
      field.value = values[0];
    }

    // 独自セレクトは、保存した値に対応するボタンの文言を表示する
    if (trigger) {
      const label = trigger.querySelector("span");
      const option = Array.from(customSelect.querySelectorAll(".error-select__options button")).find((button) => button.dataset.value === field.value);

      if (label && option) {
        label.textContent = option.textContent.trim();
      }
    }

    highlightTarget.classList.toggle("is-contact-missing", saved.missing.includes(field.name));
  });
}

function initContactPage() {
  restoreContactError();
  initErrorSelects();
  initContactErrorSubmit();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initContactPage);
} else {
  initContactPage();
}

document.addEventListener("wpcf7mailsent", function () {
  window.location.href = contactUrls.thanks;
});
function initErrorSelects() {
  document.querySelectorAll(".error-select").forEach((select) => {
    const trigger = select.querySelector(".error-select__trigger");
    const options = select.querySelector(".error-select__options");
    const valueText = trigger.querySelector("span");
    const input = select.querySelector('input[type="hidden"]');
    const buttons = [...options.querySelectorAll("button")];

    function closeOptions(returnFocus = false) {
      options.hidden = true;
      trigger.setAttribute("aria-expanded", "false");

      if (returnFocus) trigger.focus();
    }

    trigger.addEventListener("click", () => {
      const open = trigger.getAttribute("aria-expanded") === "true";

      options.hidden = open;
      trigger.setAttribute("aria-expanded", String(!open));
    });

    buttons.forEach((button) => {
      button.addEventListener("click", () => {
        input.value = button.dataset.value;
        valueText.textContent = button.textContent.trim();
        closeOptions(true);
      });
    });

    select.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        closeOptions(true);
        return;
      }

      if (!["ArrowDown", "ArrowUp"].includes(event.key)) return;

      event.preventDefault();
      options.hidden = false;
      trigger.setAttribute("aria-expanded", "true");

      const current = buttons.indexOf(document.activeElement);
      const next = event.key === "ArrowDown" ? (current + 1) % buttons.length : current <= 0 ? buttons.length - 1 : current - 1;

      buttons[next].focus();
    });

    document.addEventListener("click", (event) => {
      if (!select.contains(event.target)) closeOptions();
    });

    select.addEventListener("focusout", (event) => {
      if (!select.contains(event.relatedTarget)) closeOptions();
    });
  });
}

/*
 * お問い合わせエラーページの送信
 * 必須項目を確認し、すべてOKなら Contact Form 7 の送信APIへ送る。
 * 送信できたらサンクスページへ移動する。
 */
function initContactErrorSubmit() {
  const wrapper = document.querySelector("[data-contact-error]");
  if (!wrapper) return;

  const button = wrapper.querySelector("[data-contact-error-submit]");
  const status = wrapper.querySelector("[data-contact-error-status]");
  if (!button) return;

  // 必須項目（name属性）
  const requiredNames = ["your-name", "email", "tel", "content[]", "message", "privacy-consent"];

  const getFields = (name) => Array.from(wrapper.querySelectorAll(`[name="${CSS.escape(name)}"]`));

  // エラー表示の対象（独自セレクトはボタン側）
  const highlightTarget = (field) => field.closest(".error-select")?.querySelector(".error-select__trigger") ?? field;

  const isEmpty = (name) => {
    const fields = getFields(name);
    if (!fields.length) return false;
    if (fields[0].type === "checkbox" || fields[0].type === "radio") {
      return !fields.some((field) => field.checked);
    }
    return fields.every((field) => field.value.trim() === "");
  };

  const setMissing = (name, missing) => {
    getFields(name).forEach((field) => highlightTarget(field).classList.toggle("is-contact-missing", missing));
  };

  const showStatus = (message) => {
    if (!status) return;
    status.textContent = message;
    status.hidden = !message;
  };

  // 入力し直したら赤枠を外す
  wrapper.addEventListener("input", (event) => {
    const name = event.target.name;
    if (name && !isEmpty(name)) setMissing(name, false);
  });
  wrapper.addEventListener("change", (event) => {
    const name = event.target.name;
    if (name && !isEmpty(name)) setMissing(name, false);
  });

  // エラーページの項目と CF7 の項目を対応させる
  function buildCf7FieldMap() {
    let tags = [];
    try {
      tags = JSON.parse(wrapper.dataset.cf7Fields || "[]");
    } catch {
      tags = [];
    }
    const used = new Set();

    const pick = (localName, types) => {
      const baseName = localName.replace(/\[\]$/, "");
      const byName = tags.find((tag) => !used.has(tag.name) && tag.name === baseName);
      const byType = tags.find((tag) => !used.has(tag.name) && types.includes(tag.basetype));
      const tag = byName || byType || null;
      if (tag) used.add(tag.name);
      return tag;
    };

    // 選択肢：表示文字が CF7 の選択肢にあればそのまま、なければ同じ順番の選択肢に置き換える
    const toChoice = (tag, value, index) => {
      if (!tag.values || !tag.values.length || tag.values.includes(value)) return value;
      return tag.values[index] ?? value;
    };

    const map = [];
    const add = (localName, types, getValues) => {
      const tag = pick(localName, types);
      map.push({ localName, tag, values: tag ? getValues(tag) : [] });
    };

    const textValue = (name) => () => [getFields(name)[0]?.value.trim() ?? ""];

    // 名前で一致するもの・種類が決まっているものを先に割り当てる
    add("email", ["email"], textValue("email"));
    add("tel", ["tel"], textValue("tel"));
    add("message", ["textarea"], textValue("message"));
    add("your-name", ["text"], textValue("your-name"));
    add("privacy-consent", ["acceptance"], (tag) => (getFields("privacy-consent")[0]?.checked ? [tag.basetype === "acceptance" ? "1" : tag.values?.[0] ?? "1"] : []));
    add("content[]", ["checkbox"], (tag) => {
      const boxes = getFields("content[]");
      return boxes.map((box, index) => (box.checked ? toChoice(tag, box.value, index) : null)).filter((value) => value !== null);
    });
    add("category", ["radio", "select"], (tag) => {
      const value = getFields("category")[0]?.value ?? "";
      if (value === "") return tag.basetype === "select" ? [""] : [];
      const options = Array.from(wrapper.querySelectorAll(".error-select__options button")).filter((option) => option.dataset.value !== "");
      const index = options.findIndex((option) => option.dataset.value === value);
      return [toChoice(tag, value, index)];
    });

    // 同意欄が acceptance でない（チェックボックス）場合の予備
    const privacy = map.find((item) => item.localName === "privacy-consent");
    if (!privacy.tag) {
      privacy.tag = pick("privacy-consent", ["checkbox"]);
      if (privacy.tag) {
        privacy.values = getFields("privacy-consent")[0]?.checked ? [privacy.tag.values?.[0] ?? "1"] : [];
      }
    }

    if (!tags.length) {
      // フォーム情報が取れない場合は、エラーページの name のまま送る
      return Array.from(new Set(Array.from(wrapper.querySelectorAll("input[name], textarea[name]")).map((field) => field.name))).map((name) => {
        const fields = getFields(name);
        const values = fields.filter((field) => !(field.type === "checkbox" || field.type === "radio") || field.checked).map((field) => field.value);
        return { localName: name, tag: { name: name.replace(/\[\]$/, ""), multiple: name.endsWith("[]") }, values };
      });
    }

    console.info("Contact Form 7 の項目との対応:", map.map((item) => `${item.localName} → ${item.tag ? item.tag.name : "（なし）"}`));
    return map;
  }

  let sending = false;

  button.addEventListener("click", async (event) => {
    event.preventDefault();
    if (sending) return;

    // 1. 必須項目の確認
    const missing = requiredNames.filter(isEmpty);
    requiredNames.forEach((name) => setMissing(name, missing.includes(name)));

    const email = getFields("email")[0];
    const emailInvalid = email && email.value.trim() !== "" && !email.checkValidity();
    if (emailInvalid) setMissing("email", true);

    if (missing.length || emailInvalid) {
      showStatus(emailInvalid && !missing.length ? "メールアドレスの形式が正しくありません。" : "必須項目が入力されていません。入力してください。");
      const first = wrapper.querySelector(".is-contact-missing");
      first?.focus?.();
      return;
    }

    const endpoint = wrapper.dataset.cf7Endpoint;
    if (!endpoint || wrapper.dataset.cf7Id === "0") {
      showStatus("送信先のフォームが見つかりませんでした。");
      console.error("Contact Form 7 のフォームIDを取得できませんでした。");
      return;
    }

    // 2. Contact Form 7 へ送信（エラーページの項目を CF7 の項目名・選択肢に対応させる）
    const formData = new FormData();
    formData.append("_wpcf7", wrapper.dataset.cf7Id);
    formData.append("_wpcf7_version", wrapper.dataset.cf7Version || "");
    formData.append("_wpcf7_locale", wrapper.dataset.cf7Locale || "");
    formData.append("_wpcf7_unit_tag", wrapper.dataset.cf7UnitTag || "");
    formData.append("_wpcf7_container_post", wrapper.dataset.containerPost || "0");

    const fieldMap = buildCf7FieldMap();
    fieldMap.forEach(({ localName, tag, values }) => {
      if (!tag) return;
      const postName = tag.multiple ? `${tag.name}[]` : tag.name;
      values.forEach((value) => formData.append(postName, value));
    });

    // CF7 の項目名 → エラーページの項目名（エラー表示用）
    const cf7ToLocal = Object.fromEntries(fieldMap.filter((item) => item.tag).map((item) => [item.tag.name, item.localName]));

    sending = true;
    button.setAttribute("aria-disabled", "true");
    showStatus("");

    try {
      const response = await fetch(endpoint, {
        method: "POST",
        body: formData,
        headers: { Accept: "application/json" },
        credentials: "same-origin",
      });
      const result = await response.json();

      if (result.status === "mail_sent") {
        window.location.href = wrapper.dataset.thanksUrl || contactUrls.thanks;
        return;
      }

      // Contact Form 7 側で入力エラーになった項目に赤枠を付ける
      const invalid = result.invalid_fields || [];
      invalid.forEach((item) => {
        const name = cf7ToLocal[item.field] || item.field;
        setMissing(name, true);
        setMissing(`${name}[]`, true);
      });

      // エラーページにない項目でエラーになった場合は、その内容も表示する
      const unknown = invalid.filter((item) => !cf7ToLocal[item.field]).map((item) => `${item.field}：${item.message}`);
      const detail = invalid.length ? invalid.map((item) => item.message).filter(Boolean) : [];
      showStatus([result.message || "送信できませんでした。時間をおいてもう一度お試しください。", ...new Set(detail), ...unknown].join("\n"));
      console.warn("Contact Form 7 の送信結果:", result);
    } catch (error) {
      showStatus("送信できませんでした。時間をおいてもう一度お試しください。");
      console.error("お問い合わせの送信に失敗しました。", error);
    } finally {
      sending = false;
      button.removeAttribute("aria-disabled");
    }
  });
}
