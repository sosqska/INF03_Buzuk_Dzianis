// =====================================================
// SmartRent – skrypty JavaScript
// Autor: Dzianis Buzuk, 5TI
// =====================================================


// ---------- Zadanie 30: aktualna data i godzina ----------
function pokazCzas() {
    let teraz = new Date();

    let dzien = teraz.getDate();
    let miesiac = teraz.getMonth() + 1;   // miesiące liczone od 0!
    let rok = teraz.getFullYear();
    let godz = teraz.getHours();
    let min = teraz.getMinutes();
    let sek = teraz.getSeconds();

    // dopisujemy zero z przodu, np. 7 -> 07
    if (dzien < 10) dzien = '0' + dzien;
    if (miesiac < 10) miesiac = '0' + miesiac;
    if (godz < 10) godz = '0' + godz;
    if (min < 10) min = '0' + min;
    if (sek < 10) sek = '0' + sek;

    document.getElementById('zegar').innerHTML =
        dzien + '.' + miesiac + '.' + rok + ' ' + godz + ':' + min + ':' + sek;
}

// uruchamiamy od razu i potem co 1000 ms (1 sekunda)
pokazCzas();
setInterval(pokazCzas, 1000);


// ---------- Zadanie 25 i 29: wyszukiwarka + filtr kategorii ----------
// Wywoływana przy wpisywaniu tekstu (oninput) i zmianie listy (onchange)
function filtrujSprzet() {
    let tekst = document.getElementById('szukaj').value.toLowerCase();
    let kategoria = document.getElementById('filtr-kategoria').value;

    let wiersze = document.querySelectorAll('#tabela-sprzet tbody tr');
    let widoczne = 0;

    for (let i = 0; i < wiersze.length; i++) {
        let nazwa = wiersze[i].cells[0].textContent.toLowerCase();
        let kat = wiersze[i].cells[1].textContent;

        let pasujeNazwa = nazwa.includes(tekst);
        let pasujeKategoria = (kategoria == '' || kat == kategoria);

        if (pasujeNazwa && pasujeKategoria) {
            wiersze[i].style.display = '';       // pokaż
            widoczne++;
        } else {
            wiersze[i].style.display = 'none';   // ukryj
        }
    }

    // komunikat, gdy nic nie pasuje
    if (widoczne == 0) {
        document.getElementById('brak-wynikow').style.display = 'block';
    } else {
        document.getElementById('brak-wynikow').style.display = 'none';
    }
}


// ---------- Zadanie 26: walidacja formularzy ----------

// Wypisuje listę błędów w <div id="bledy-js">
function pokazBledy(bledy) {
    let html = '';
    for (let i = 0; i < bledy.length; i++) {
        html += '<p class="komunikat blad">' + bledy[i] + '</p>';
    }
    document.getElementById('bledy-js').innerHTML = html;
}

// Formularz sprzętu (dodawanie i edycja)
function sprawdzSprzet() {
    let bledy = [];

    let nazwa = document.getElementById('nazwa').value.trim();
    let kategoria = document.getElementById('id_kategorii').value;
    let numer = document.getElementById('numer_seryjny').value.trim();
    let cena = Number(document.getElementById('cena').value);

    if (nazwa.length < 3) {
        bledy.push('Nazwa musi mieć co najmniej 3 znaki.');
    }
    if (kategoria == '') {
        bledy.push('Wybierz kategorię.');
    }
    if (numer == '') {
        bledy.push('Podaj numer seryjny.');
    }
    if (isNaN(cena) || cena <= 0 || cena > 1000) {
        bledy.push('Cena musi być większa od 0 i nie większa niż 1000 zł.');
    }

    pokazBledy(bledy);

    // false = formularz NIE zostanie wysłany
    return bledy.length == 0;
}

// Formularz klienta (dodawanie i edycja)
function sprawdzKlienta() {
    let bledy = [];

    let imie = document.getElementById('imie').value.trim();
    let nazwisko = document.getElementById('nazwisko').value.trim();
    let email = document.getElementById('email').value.trim();
    let telefon = document.getElementById('telefon').value.trim();

    if (imie.length < 2) {
        bledy.push('Imię musi mieć co najmniej 2 znaki.');
    }
    if (nazwisko.length < 2) {
        bledy.push('Nazwisko musi mieć co najmniej 2 znaki.');
    }
    // prosty test e-maila: musi zawierać @ i kropkę po @
    if (email.indexOf('@') < 1 || email.lastIndexOf('.') < email.indexOf('@')) {
        bledy.push('Podaj poprawny adres e-mail.');
    }
    // telefon nieobowiązkowy, ale jeśli wpisany – 9 cyfr
    if (telefon != '' && (telefon.length != 9 || isNaN(telefon))) {
        bledy.push('Telefon musi mieć dokładnie 9 cyfr.');
    }

    pokazBledy(bledy);
    return bledy.length == 0;
}

// Formularz nowego wypożyczenia
function sprawdzWypozyczenie() {
    let bledy = [];

    let klient = document.getElementById('id_klienta').value;
    let dni = Number(document.getElementById('liczba_dni').value);
    let zaznaczone = document.querySelectorAll('input[name="sprzet[]"]:checked');

    if (klient == '') {
        bledy.push('Wybierz klienta.');
    }
    if (zaznaczone.length == 0) {
        bledy.push('Zaznacz co najmniej jedno urządzenie.');
    }
    if (dni < 1 || dni > 30) {
        bledy.push('Liczba dni musi być od 1 do 30.');
    }

    pokazBledy(bledy);
    return bledy.length == 0;
}


// ---------- Zadanie 27: potwierdzenie usunięcia ----------
function potwierdzUsuniecie() {
    // confirm zwraca true (OK) albo false (Anuluj)
    // false zatrzymuje wysłanie formularza
    return confirm('Czy na pewno chcesz usunąć ten rekord?');
}


// ---------- Zadanie 28: kalkulator kosztu ----------
function obliczKoszt() {
    let dni = Number(document.getElementById('liczba_dni').value);
    let zaznaczone = document.querySelectorAll('input[name="sprzet[]"]:checked');

    let sumaDzienna = 0;
    for (let i = 0; i < zaznaczone.length; i++) {
        // cenę bierzemy z atrybutu data-cena
        sumaDzienna += Number(zaznaczone[i].dataset.cena);
    }

    let koszt = sumaDzienna * dni;
    document.getElementById('koszt').innerHTML = koszt.toFixed(2) + ' zł';
}
