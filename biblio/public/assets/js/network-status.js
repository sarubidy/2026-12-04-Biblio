document.addEventListener("DOMContentLoaded", () => {
  let notice = document.querySelector("#networkStatusNotice");
  const draftKey = `biblio:form-draft:${location.pathname}`;

  function restoreDraft() {
    try {
      const draft = JSON.parse(sessionStorage.getItem(draftKey) || "null");
      if (!draft) return;
      const form = [...document.forms].find((candidate) => candidate.action === draft.action);
      if (!form) return;
      for (const [name, values] of Object.entries(draft.values)) {
        const controls = [...form.elements].filter((control) => control.name === name);
        controls.forEach((control, index) => {
          if (control.type === "checkbox" || control.type === "radio") {
            control.checked = values.includes(control.value);
          } else if (control.tagName === "SELECT" && control.multiple) {
            [...control.options].forEach((option) => { option.selected = values.includes(option.value); });
          } else if (index === 0) {
            control.value = values[0] ?? "";
          }
        });
      }
      sessionStorage.removeItem(draftKey);
      show("Vos saisies précédentes ont été restaurées après l’échec de la requête.");
    } catch (_) {
      sessionStorage.removeItem(draftKey);
    }
  }

  function saveDraft(form) {
    if (!(form instanceof HTMLFormElement)) return;
    const values = {};
    for (const [name, value] of new FormData(form)) {
      if (typeof value !== "string") continue;
      (values[name] ||= []).push(value);
    }
    try {
      sessionStorage.setItem(draftKey, JSON.stringify({ action: form.action, values }));
    } catch (_) {
      // Le message réseau reste affiché même si le navigateur désactive le stockage.
    }
  }

  function show(message) {
    if (!notice) {
      notice = document.createElement("div");
      notice.id = "networkStatusNotice";
      notice.className = "alert alert-warning alert-dismissible fade show m-3";
      notice.setAttribute("role", "alert");
      notice.setAttribute("aria-live", "assertive");
      document.body.prepend(notice);
    }
    notice.textContent = message;
  }

  function hide() {
    notice?.remove();
    notice = null;
  }

  window.addEventListener("offline", () => {
    show("Connexion Internet perdue. Vérifiez votre réseau ; certaines actions ne pourront pas être enregistrées.");
  });
  window.addEventListener("online", () => {
    if (notice) show("Connexion rétablie. Vous pouvez réessayer votre action.");
    window.setTimeout(hide, 5000);
  });
  window.addEventListener("app:network-error", (event) => {
    saveDraft(event.detail?.form);
    show("La requête a échoué : impossible de joindre le serveur. Vérifiez votre connexion et réessayez.");
  });
  document.addEventListener("submit", (event) => {
    if (!navigator.onLine) {
      event.preventDefault();
      show("Impossible d’envoyer le formulaire sans connexion Internet. Rétablissez la connexion puis réessayez.");
    }
  }, true);

  if (!navigator.onLine) {
    show("Vous êtes hors ligne. Vérifiez votre connexion avant de continuer.");
  }
  restoreDraft();
});
