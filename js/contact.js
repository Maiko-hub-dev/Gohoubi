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
