// Pobranie elementu HTML o klasie "confirmation-container"
// Jest to kontener, który będzie wyświetlał komunikat potwierdzający.
let confirmation_container = document.querySelector(".confirmation-container");

// Pobranie elementu HTML o klasie "confirmation-info-hidden"
// Zawiera ukrytą informację o statusie operacji.
let confirmation_info_hidden = document.querySelector(".confirmation-info-hidden");

// Sprawdzenie, czy tekst znajdujący się w ukrytym elemencie zawiera słowo "sukces".
if (confirmation_info_hidden.textContent.includes("sukces")) {

    // Ustawienie opóźnienia wynoszącego 1500 ms (1,5 sekundy).
    // Po upływie tego czasu do kontenera zostaje dodana klasa "active",
    // która np. może odpowiadać za wyświetlenie komunikatu.
    setTimeout(function () {
        confirmation_container.classList.add("active");
    }, 1500);

    // Ustawienie kolejnego opóźnienia wynoszącego 3000 ms (3 sekundy).
    // Po upływie tego czasu klasa "active" zostaje usunięta,
    // co np. powoduje ponowne ukrycie komunikatu.
    setTimeout(function () {
        confirmation_container.classList.remove("active");
    }, 3000);

}