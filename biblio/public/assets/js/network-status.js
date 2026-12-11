document.addEventListener("DOMContentLoaded", () => {
  let notice = document.querySelector("#networkStatusNotice");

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
  window.addEventListener("app:network-error", () => {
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
});
