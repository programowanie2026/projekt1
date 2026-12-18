// Pobranie wszystkich elementów HTML posiadających klasę "btn-del".
// querySelectorAll zwraca listę wszystkich znalezionych elementów.
let btns = document.querySelectorAll(".btn-del");

// Wyświetlenie pobranych przycisków w konsoli (przydatne podczas debugowania).
// console.log(btns)

// Iteracja po wszystkich znalezionych przyciskach.
// Każdy przycisk jest kolejno przypisywany do zmiennej "btn".
btns.forEach(btn => {

    // Wyświetlenie aktualnego przycisku w konsoli (debugowanie).
    // console.log(btn)

    // Dodanie nasłuchiwania zdarzenia kliknięcia do aktualnego przycisku.
    btn.addEventListener("click", function () {

        // Wyświetlenie komunikatu testowego po kliknięciu.
        // alert("kliknąłem")

        // Pobranie wartości atrybutu data-name z klikniętego przycisku.
        let name = btn.dataset.name;

        // Pobranie wartości atrybutu data-id.
        // Będzie to identyfikator elementu przeznaczonego do usunięcia.
        let id = btn.dataset.id;

        // Pobranie wartości atrybutu data-bookmark.
        // Może określać rodzaj lub kategorię usuwanego elementu.
        let bookmark = btn.dataset.bookmark;

        // Pobranie adresu URL, pod który zostanie przekierowany użytkownik.
        let url = btn.dataset.url;

        // Przygotowanie treści komunikatu z prośbą o potwierdzenie usunięcia.
        // W komunikacie wyświetlana jest kategoria oraz nazwa elementu.
        let text = "czy chcesz usunąć " + bookmark + " " + name + "?";

        // Wyświetlenie okna dialogowego confirm().
        // Jeśli użytkownik kliknie OK, metoda zwróci true.
        // Jeśli kliknie Anuluj, metoda zwróci false.
        if (confirm(text) == true) {

            // Jeśli użytkownik potwierdzi usunięcie,
            // następuje przekierowanie na wskazany adres URL.
            // Do adresu dopisywany jest parametr id zawierający
            // identyfikator elementu przeznaczonego do usunięcia.
            window.location.href = url + "?id=" + id;

        } else {

            // Jeśli użytkownik anuluje operację,
            // przypisywany jest komunikat informujący o anulowaniu.
            // W obecnej wersji kodu zmienna "text" nie jest już nigdzie wyświetlana.
            text = "You canceled!";
        }
    });
});