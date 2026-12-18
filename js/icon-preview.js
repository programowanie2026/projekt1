// Pobranie elementu HTML o identyfikatorze "icon".
// Jest to pole formularza, w którym użytkownik wpisuje nazwę ikony.
let icon = document.querySelector("#icon");

// Pobranie elementu HTML o identyfikatorze "icon-preview".
// Element ten będzie służył do wyświetlania podglądu ikony.
let icon_preview = document.querySelector("#icon-preview");

// Dodanie nasłuchiwania zdarzenia "keyup" do pola formularza.
// Zdarzenie zostanie wywołane za każdym razem, gdy użytkownik
// puści klawisz po wpisaniu lub zmianie tekstu w polu.
icon.addEventListener("keyup", function () {

    // Ustawienie atrybutu "class" elementu podglądu ikony.
    // icon.value pobiera aktualną wartość wpisaną przez użytkownika.
    // Do wpisanej wartości dodawana jest klasa "icon".
    // Dzięki temu podgląd ikony aktualizuje się na bieżąco
    // podczas wpisywania jej nazwy.
    icon_preview.setAttribute("class", icon.value + " icon");

});