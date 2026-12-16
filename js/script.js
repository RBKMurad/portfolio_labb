// script.js – JavaScript styr beteendet.
// data-js-action = vilken funktion, data-* = information, data-js-target = var resultatet visas.

// Hittar ett element via data-js-target (och valfria data-attribut)
function findTarget(name, filter) {
  let selector = '[data-js-target="' + name + '"]';
  if (filter) {
    for (const key in filter) {
      selector += '[data-' + key + '="' + filter[key] + '"]';
    }
  }
  return document.querySelector(selector);
}

// ACTION "toggle": visa eller dölj menyn
function toggleMenu(button) {
  const menu = findTarget("menu");
  if (!menu) return;
  menu.hidden = !menu.hidden;
  button.setAttribute("aria-expanded", String(!menu.hidden));
}

// ACTION "expand": visa eller dölj projektets detaljer
function expandProject(button) {
  const details = findTarget("project-details", { project: button.dataset.project });
  if (!details) return;
  details.hidden = !details.hidden;
  button.setAttribute("aria-expanded", String(!details.hidden));
  button.textContent = details.hidden ? "Visa mer om projektet" : "Visa mindre";
}

// ACTION "copy": kopiera e-postadressen
function copyEmail(button) {
  const status = findTarget("copy-status");
  const showMessage = function (text) {
    if (status) status.textContent = text;
  };
  if (!navigator.clipboard) {
    showMessage("Det gick inte att kopiera.");
    return;
  }
  navigator.clipboard.writeText(button.dataset.email).then(
    function () { showMessage("E-postadressen " + button.dataset.email + " är kopierad."); },
    function () { showMessage("Det gick inte att kopiera."); }
  );
}

// ACTION "validate": kontrollera formuläret innan det skickas
function validateForm(form, event) {
  const status = findTarget("form-status");
  const errors = [];

  if (form.dataset.form === "contact") {
    if (form.elements["name"].value.trim() === "") {
      errors.push("Fyll i ditt namn.");
    }
    if (!/^\S+@\S+\.\S+$/.test(form.elements["email"].value.trim())) {
      errors.push("Fyll i en giltig e-postadress.");
    }
    if (form.elements["message"].value.trim() === "") {
      errors.push("Skriv ett meddelande.");
    }
  }

  if (errors.length > 0) {
    event.preventDefault();
    if (status) status.textContent = errors.join(" ");
  } else if (status) {
    status.textContent = "";
  }
}

// Koppling: varje ACTION pekar på en funktion
const actions = {
  "toggle-menu": toggleMenu,
  "expand-project": expandProject,
  "copy-email": copyEmail,
  "validate-form": validateForm
};

// Klick: kör funktionen för närmaste data-js-action
document.addEventListener("click", function (event) {
  const element = event.target.closest("[data-js-action]");
  if (!element || element.tagName === "FORM") return;
  const action = actions[element.dataset.jsAction];
  if (action) action(element, event);
});

// Formulär: kör funktionen när formuläret skickas
document.addEventListener("submit", function (event) {
  const form = event.target.closest("[data-js-action]");
  if (!form) return;
  const action = actions[form.dataset.jsAction];
  if (action) action(form, event);
});

// Vid sidladdning: dölj projektens detaljer
document.querySelectorAll('[data-js-target="project-details"]').forEach(function (details) {
  details.hidden = true;
  const button = document.querySelector(
    '[data-js-action="expand-project"][data-project="' + details.dataset.project + '"]'
  );
  if (button) button.setAttribute("aria-expanded", "false");
});