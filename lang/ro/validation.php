<?php

/*
| Mesajele de eroare ale formularelor, în română (spec 3.1: apar cu roșu, sub câmpul la care se referă).
| Secțiunea "custom" conține mesajele exacte pentru fiecare câmp și regulă din specificații.
*/
return [
    'required' => 'Câmpul :attribute este obligatoriu.',
    'string' => 'Câmpul :attribute trebuie să fie text.',
    'integer' => 'Câmpul :attribute nu este valid.',
    'numeric' => 'Câmpul :attribute trebuie să fie un număr.',
    'in' => 'Valoarea aleasă pentru :attribute nu este validă.',
    'exists' => 'Valoarea aleasă pentru :attribute nu este validă.',
    'unique' => 'Valoarea câmpului :attribute este deja folosită.',
    'same' => 'Câmpurile :attribute și :other trebuie să coincidă.',
    'regex' => 'Formatul câmpului :attribute nu este valid.',
    'date_format' => 'Câmpul :attribute nu este o dată validă.',
    'before_or_equal' => 'Câmpul :attribute nu poate fi după :date.',
    'min' => ['string' => 'Câmpul :attribute trebuie să aibă cel puțin :min caractere.'],
    'max' => ['string' => 'Câmpul :attribute poate avea cel mult :max caractere.'],
    'between' => ['numeric' => 'Câmpul :attribute trebuie să fie între :min și :max.'],

    'custom' => [
        // Spec 3.2 – Înregistrare
        'username' => [
            'required' => 'Introduceți username-ul.',
            'min' => 'Username-ul trebuie să aibă între 3 și 20 de caractere.',
            'max' => 'Username-ul trebuie să aibă între 3 și 20 de caractere.',
            'regex' => 'Username-ul poate conține doar litere și cifre.',
            'unique' => 'Acest username este deja folosit.',
        ],
        'email' => [
            'required' => 'Introduceți email-ul.',
            'max' => 'Email-ul poate avea cel mult 100 de caractere.',
            'regex' => 'Introduceți un email în formatul nume@domeniu.extensie.',
            'unique' => 'Acest email este deja folosit.',
        ],
        'password' => [
            'required' => 'Introduceți parola.',
            'min' => 'Parola trebuie să aibă între 8 și 30 de caractere.',
            'max' => 'Parola trebuie să aibă între 8 și 30 de caractere.',
            'regex' => 'Parola trebuie să conțină cel puțin o literă și cel puțin o cifră.',
        ],
        'password_confirmation' => [
            'required' => 'Confirmați parola.',
            'same' => 'Parolele nu coincid.',
        ],
        // Spec 3.5 – Tranzacții
        'type' => [
            'required' => 'Alegeți tipul: Venit sau Cheltuială.',
            'in' => 'Alegeți tipul: Venit sau Cheltuială.',
        ],
        'amount' => [
            'required' => 'Introduceți suma.',
            'regex' => 'Suma trebuie să fie între 0,01 și 999.999,99, cu cel mult 2 zecimale.',
            'numeric' => 'Suma trebuie să fie între 0,01 și 999.999,99, cu cel mult 2 zecimale.',
            'between' => 'Suma trebuie să fie între 0,01 și 999.999,99, cu cel mult 2 zecimale.',
        ],
        'date' => [
            'required' => 'Introduceți data.',
            'date_format' => 'Data nu este validă.',
            'before_or_equal' => 'Data nu poate fi în viitor.',
        ],
        'category_id' => [
            'required' => 'Alegeți categoria.',
            'integer' => 'Alegeți o categorie din listă.',
            'exists' => 'Alegeți o categorie din listă, de tipul ales.',
        ],
        'description' => [
            'max' => 'Descrierea poate avea cel mult 100 de caractere.',
        ],
        // Spec 3.6 – Categorii
        'name' => [
            'required' => 'Introduceți numele categoriei.',
            'min' => 'Numele trebuie să aibă între 2 și 30 de caractere.',
            'max' => 'Numele trebuie să aibă între 2 și 30 de caractere.',
            'unique' => 'Există deja o categorie cu acest nume și acest tip.',
        ],
        // Spec 3.7 – Bugete (suma are alt interval decât la tranzacții)
        'budget_amount' => [
            'required' => 'Introduceți suma bugetului.',
            'range' => 'Suma bugetului trebuie să fie între 1,00 și 999.999,99, cu cel mult 2 zecimale.',
        ],
    ],

    'attributes' => [
        'username' => 'Username',
        'email' => 'Email',
        'password' => 'Parolă',
        'password_confirmation' => 'Confirmare parolă',
        'type' => 'Tip',
        'amount' => 'Sumă',
        'date' => 'Dată',
        'category_id' => 'Categorie',
        'description' => 'Descriere',
        'name' => 'Nume',
        'month' => 'Luna',
        'year' => 'Anul',
    ],
];
