// ======== PRZEWIJANIE DO SEKCJI HERO ========
window.addEventListener("load", () => {
  if (window.location.hash) {
    window.location.hash = "#hero";
  } else {
    const hero = document.getElementById("hero");
    if (hero) hero.scrollIntoView({ behavior: "smooth" });
  }
});


// ======== PODŚWIETLANIE AKTYWNYCH LINKÓW ========
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll("nav a");

window.addEventListener("scroll", () => {
  let current = "";
  sections.forEach(section => {
    const sectionTop = section.offsetTop - 120;
    if (scrollY >= sectionTop) current = section.getAttribute("id");
  });

  navLinks.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href") === "#" + current) {
      link.classList.add("active");
    }
  });
});


// ======== FORMULARZ REZERWACJI ========
document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("#rezerwacja form");
  if (!form) return;

  const dateInput = document.getElementById("data");
  const timeInput = document.getElementById("godzina");

  // Tworzymy element komunikatu (pod godziną)
  const info = document.createElement("div");
  info.classList.add("info-default");
  timeInput.insertAdjacentElement("afterend", info);

  // Funkcja do wyświetlania komunikatów
  function pokazKomunikat(typ, tekst) {
    info.textContent = tekst;
    info.className = ""; 
    info.classList.add("show");
    if (typ === "error") info.classList.add("info-error");
    else if (typ === "success") info.classList.add("info-success");
    else info.classList.add("info-default");
  }

  // Godziny otwarcia
  const godzinyOtwarcia = {
    0: { min: "12:00", max: "20:00", nazwa: "niedzielę" },
    1: { min: "10:00", max: "21:00", nazwa: "poniedziałek" },
    2: { min: "10:00", max: "21:00", nazwa: "wtorek" },
    3: { min: "10:00", max: "21:00", nazwa: "środę" },
    4: { min: "10:00", max: "21:00", nazwa: "czwartek" },
    5: { min: "12:00", max: "23:00", nazwa: "piątek" },
    6: { min: "12:00", max: "23:00", nazwa: "sobotę" },
  };

  const dni = ["niedzielę", "poniedziałek", "wtorek", "środę", "czwartek", "piątek", "sobotę"];

  // Aktualna data/godzina
  const teraz = new Date();
  const rok = teraz.getFullYear();
  const miesiac = String(teraz.getMonth() + 1).padStart(2, "0");
  const dzien = String(teraz.getDate()).padStart(2, "0");
  const dzisiejszaData = `${rok}-${miesiac}-${dzien}`;
  const aktualnaGodzina = String(teraz.getHours()).padStart(2, "0") + ":" + String(teraz.getMinutes()).padStart(2, "0");

  dateInput.value = dzisiejszaData;
  dateInput.min = dzisiejszaData;
  timeInput.value = aktualnaGodzina;

  // Funkcja do aktualizacji zakresu godzin
  function aktualizujGodziny() {
    const wybranaData = new Date(dateInput.value);
    const dzienTygodnia = wybranaData.getDay();
    const godziny = godzinyOtwarcia[dzienTygodnia];

    if (godziny) {
      timeInput.min = godziny.min;
      timeInput.max = godziny.max;
      pokazKomunikat("default", `W ${godziny.nazwa} restauracja czynna od ${godziny.min} do ${godziny.max}.`);
    }
  }

  dateInput.addEventListener("change", aktualizujGodziny);
  aktualizujGodziny();

  // Walidacja i wysyłka
  form.addEventListener("submit", (e) => {
    const wybranaData = new Date(dateInput.value);
    const dzienTygodnia = wybranaData.getDay();
    const godziny = godzinyOtwarcia[dzienTygodnia];
    const wybranaGodzina = timeInput.value;

    // Sprawdź datę
    if (wybranaData < new Date(dzisiejszaData)) {
      e.preventDefault();
      pokazKomunikat("error", "Nie można wybrać daty wcześniejszej niż dzisiejsza!");
      timeInput.classList.add("error");
      return;
    }

    // Sprawdź godziny otwarcia
    if (wybranaGodzina < godziny.min || wybranaGodzina > godziny.max) {
      e.preventDefault();
      pokazKomunikat("error", `W ${dni[dzienTygodnia]} restauracja jest czynna od ${godziny.min} do ${godziny.max}.`);
      timeInput.classList.add("error");
      return;
    }

    // Sukces — pokaż komunikat i WYŚLIJ formularz do PHP
    pokazKomunikat("success", "Rezerwacja została pomyślnie wysłana!");
    timeInput.classList.remove("error");
    alert("Dziękujemy! Rezerwacja została wysłana.");

    // 🔥 tu faktycznie wysyłamy dane metodą POST do PHP
    form.submit();
  });
});


// ======== ANIMACJE SEKCJI ========
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  },
  { threshold: 0.1 }
);

sections.forEach(section => observer.observe(section));
