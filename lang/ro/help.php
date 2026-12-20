<?php

// Conținutul paginii Help (spec 3.9): câte o secțiune pentru fiecare pagină 3.2–3.8.
return [
    'sections' => [
        'register' => [
            'title' => 'Înregistrare',
            'steps' => [
                'Deschideți pagina Înregistrare din meniu.',
                'Completați Username (3–20 caractere, doar litere și cifre), Email (format nume@domeniu.extensie), Parolă (8–30 caractere, cel puțin o literă și o cifră) și Confirmare parolă.',
                'Apăsați „Creează cont”. Dacă un câmp este greșit, mesajul de eroare apare cu roșu sub el.',
                'După crearea contului se deschide pagina Autentificare cu mesajul „Cont creat. Vă puteți autentifica.”. Contul nou are deja categoriile predefinite.',
            ],
        ],
        'login' => [
            'title' => 'Autentificare și deconectare',
            'steps' => [
                'Introduceți Username și Parolă, apoi apăsați „Autentificare”.',
                'Dacă datele sunt corecte se deschide Panoul. Altfel apare mesajul „Username sau parolă incorectă”.',
                'Pentru a ieși din cont apăsați „Deconectare” în dreapta meniului.',
                'Sesiunea se închide automat după 30 de minute fără activitate.',
            ],
        ],
        'dashboard' => [
            'title' => 'Panou',
            'steps' => [
                'Soldul curent este diferența dintre toate veniturile și toate cheltuielile. Un sold negativ apare cu roșu.',
                'Sub sold vedeți veniturile și cheltuielile din luna curentă.',
                'Dacă un buget al lunii curente este depășit, avertizarea apare pe Panou.',
                'Lista arată ultimele 5 tranzacții. Butonul „Adaugă tranzacție” deschide formularul de adăugare.',
            ],
        ],
        'transactions' => [
            'title' => 'Tranzacții',
            'steps' => [
                'Apăsați „Adaugă tranzacție”, alegeți Tipul (Venit sau Cheltuială), Suma (0,01–999.999,99, cu virgulă sau punct), Data (nu în viitor), Categoria și, opțional, Descrierea (maximum 100 de caractere). Apăsați „Salvează”.',
                'Lista are 20 de tranzacții pe pagină, cele mai recente primele. Folosiți butoanele „Înapoi” și „Înainte” pentru celelalte pagini.',
                '„Editează” deschide formularul completat cu datele tranzacției. „Șterge” cere confirmarea „Sigur ștergeți tranzacția?”: „Da” o șterge, „Nu” o păstrează.',
                'Filtrele de deasupra listei (perioadă, categorie, tip, text din descriere) se pot combina. Apăsați „Aplică filtrele”; „Șterge filtrele” afișează din nou toată lista.',
            ],
        ],
        'categories' => [
            'title' => 'Categorii',
            'steps' => [
                'Contul are categorii predefinite: Mâncare, Chirie, Utilități, Transport, Sănătate, Distracție, Altele (cheltuieli) și Salariu, Bursă, Alte venituri (venituri).',
                'Pentru o categorie nouă scrieți Numele (2–30 caractere), alegeți Tipul și apăsați „Adaugă”. Nu pot exista două categorii cu același nume și același tip.',
                '„Redenumește” schimbă numele categoriei, cu aceleași reguli.',
                '„Șterge” elimină o categorie fără tranzacții, după confirmare. O categorie care are tranzacții nu poate fi ștearsă.',
            ],
        ],
        'budgets' => [
            'title' => 'Bugete',
            'steps' => [
                'Alegeți luna și anul și apăsați „Afișează” pentru a vedea bugetele acelei luni.',
                'Pentru un buget nou alegeți categoria de cheltuieli, luna, anul și suma (1,00–999.999,99), apoi apăsați „Salvează”. Un buget salvat din nou pentru aceeași categorie și lună îl înlocuiește pe cel vechi.',
                'Fiecare buget arată suma cheltuită, suma rămasă și o bară de progres: verde sub 80%, galben între 80% și 100% („Aproape de limita bugetului”), roșu peste 100% („Buget depășit cu X lei”).',
            ],
        ],
        'reports' => [
            'title' => 'Rapoarte',
            'steps' => [
                'Alegeți luna și anul (implicit luna curentă) și apăsați „Afișează”.',
                'Pagina arată totalul veniturilor, totalul cheltuielilor și diferența lor.',
                'Tabelul și graficul circular arată cheltuielile lunii pe categorii, cu procentul din total. Graficul cu bare compară veniturile și cheltuielile din ultimele 6 luni.',
                'Dacă luna aleasă nu are tranzacții, apare mesajul „Nu există tranzacții în luna selectată”.',
            ],
        ],
    ],
    'language_note' => 'Limba se schimbă din comutatorul RO / EN din dreapta meniului și se păstrează la următoarea autentificare.',
];
