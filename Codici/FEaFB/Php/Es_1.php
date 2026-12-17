<?php

// ==========================================================
// 1. CREAZIONE DEL CATALOGO
// ==========================================================

// Un array multidimensionale è un array che contiene
// al suo interno altri array.

// Utilizziamo un array associativo per rappresentare
// ogni videogioco attraverso coppie chiave-valore.

$catalogo = [

    [
        "titolo" => "Minecraft",
        "genere" => "Sandbox",
        "prezzo" => 30.00,
        "quantita" => 10,
        "anno" => 2011
    ],

    [
        "titolo" => "Elden Ring",
        "genere" => "RPG",
        "prezzo" => 60.00,
        "quantita" => 5,
        "anno" => 2022
    ],

    [
        "titolo" => "The Witcher 3",
        "genere" => "RPG",
        "prezzo" => 25.00,
        "quantita" => 8,
        "anno" => 2015
    ],

    [
        "titolo" => "FIFA 23",
        "genere" => "Sportivo",
        "prezzo" => 40.00,
        "quantita" => 0,
        "anno" => 2022
    ],

    [
        "titolo" => "Cyberpunk 2077",
        "genere" => "Action RPG",
        "prezzo" => 50.00,
        "quantita" => 7,
        "anno" => 2020
    ]
];


// ==========================================================
// 2. FUNZIONE PER VISUALIZZARE IL CATALOGO
// ==========================================================

// Una funzione è un blocco di codice riutilizzabile
// che esegue una determinata operazione.

// Il parametro $catalogo rappresenta l'array che
// passeremo alla funzione durante la sua chiamata.

function mostraCatalogo($catalogo)
{
    // Il foreach permette di scorrere tutti gli
    // elementi contenuti all'interno di un array.

    // Ad ogni iterazione $gioco rappresenta un singolo
    // videogioco presente nel catalogo.

    foreach ($catalogo as $gioco)
    {
        // echo permette di stampare informazioni.
        // Il punto permette di concatenare stringhe.
        // <br> permette di andare a capo nel browser.

        echo "Titolo: " . $gioco["titolo"] . "<br>";
        echo "Genere: " . $gioco["genere"] . "<br>";
        echo "Prezzo: " . $gioco["prezzo"] . " €<br>";
        echo "Quantità: " . $gioco["quantita"] . "<br>";
        echo "Anno: " . $gioco["anno"] . "<br>";

        // Attraverso una condizione controlliamo
        // se il prodotto è disponibile.

        if ($gioco["quantita"] > 0)
        {
            echo "Stato: Disponibile<br>";
        }
        else
        {
            echo "Stato: Esaurito<br>";
        }

        // Linea orizzontale HTML per separare i prodotti.

        echo "<hr>";
    }
}


// ==========================================================
// 3. FUNZIONE PER CALCOLARE LO SCONTO
// ==========================================================

// La funzione riceve il totale dell'acquisto
// e restituisce una percentuale di sconto.

// Controlliamo prima le condizioni con importo maggiore.

function calcolaSconto($totale)
{
    if ($totale >= 150)
    {
        return 20;
    }
    elseif ($totale >= 100)
    {
        return 15;
    }
    elseif ($totale >= 50)
    {
        return 10;
    }
    else
    {
        return 0;
    }

    // return termina l'esecuzione della funzione
    // e restituisce un valore al chiamante.
}


// ==========================================================
// 4. FUNZIONE PER CALCOLARE IL TOTALE FINALE
// ==========================================================

// La funzione riceve due parametri:
// il totale iniziale e la percentuale di sconto.

function calcolaTotale($totale, $sconto)
{
    // Calcoliamo il valore economico dello sconto.

    $valoreSconto = ($totale * $sconto) / 100;

    // Sottraiamo lo sconto dal totale iniziale.

    $totaleFinale = $totale - $valoreSconto;

    // round permette di arrotondare un numero.
    // Il secondo parametro indica le cifre decimali.

    return round($totaleFinale, 2);
}


// ==========================================================
// 5. FUNZIONE PER INDIVIDUARE IL GIOCO PIÙ COSTOSO
// ==========================================================

function trovaPiuCostoso($catalogo)
{
    // Inizializziamo la variabile con il primo elemento.
    // Gli indici degli array numerici iniziano da zero.

    $piuCostoso = $catalogo[0];

    // Scorriamo tutti i videogiochi.

    foreach ($catalogo as $gioco)
    {
        // Se troviamo un videogioco con un prezzo
        // maggiore, aggiorniamo la variabile.

        if ($gioco["prezzo"] > $piuCostoso["prezzo"])
        {
            $piuCostoso = $gioco;
        }
    }

    // Restituiamo l'intero videogioco individuato.

    return $piuCostoso;
}


// ==========================================================
// 6. FUNZIONE PER INDIVIDUARE IL GIOCO MENO COSTOSO
// ==========================================================

function trovaMenoCostoso($catalogo)
{
    // Assumiamo inizialmente che il primo elemento
    // sia quello con il prezzo più basso.

    $menoCostoso = $catalogo[0];

    foreach ($catalogo as $gioco)
    {
        // Confrontiamo il prezzo corrente con quello
        // più basso trovato fino a questo momento.

        if ($gioco["prezzo"] < $menoCostoso["prezzo"])
        {
            $menoCostoso = $gioco;
        }
    }

    return $menoCostoso;
}


// ==========================================================
// 7. FUNZIONE PER CALCOLARE IL VALORE DEL MAGAZZINO
// ==========================================================

function calcolaMagazzino($catalogo)
{
    // Una variabile accumulatore permette di sommare
    // progressivamente diversi valori.

    $valoreTotale = 0;

    foreach ($catalogo as $gioco)
    {
        // Moltiplichiamo il prezzo del singolo prodotto
        // per il numero di copie disponibili.

        $valoreProdotto = $gioco["prezzo"] * $gioco["quantita"];

        // L'operatore += aggiunge un valore alla variabile.
        // Equivale a scrivere:
        // $valoreTotale = $valoreTotale + $valoreProdotto;

        $valoreTotale += $valoreProdotto;
    }

    return $valoreTotale;
}


// ==========================================================
// 8. FUNZIONE PER CALCOLARE LE COPIE DISPONIBILI
// ==========================================================

function contaCopie($catalogo)
{
    $numeroCopie = 0;

    foreach ($catalogo as $gioco)
    {
        // Sommiamo le quantità di tutti i prodotti.

        $numeroCopie += $gioco["quantita"];
    }

    return $numeroCopie;
}


// ==========================================================
// 9. INIZIO DEL PROGRAMMA PRINCIPALE
// ==========================================================

// Dopo aver dichiarato tutte le funzioni possiamo
// iniziare a utilizzarle all'interno del programma.

echo "<h1>NEGOZIO DI VIDEOGIOCHI</h1>";

echo "<h2>CATALOGO INIZIALE</h2>";

// Richiamiamo la funzione passando il catalogo
// come argomento.

mostraCatalogo($catalogo);


// ==========================================================
// 10. SIMULAZIONE DELL'ACQUISTO
// ==========================================================

// Queste variabili simulano i dati inseriti da un utente.
// Possiamo modificarle per effettuare diversi test.

$giocoScelto = "Elden Ring";
$quantitaRichiesta = 2;

// Una variabile booleana può assumere due valori:
// true oppure false.

// La utilizziamo come flag per verificare se abbiamo
// trovato il videogioco richiesto.

$trovato = false;

echo "<h2>SIMULAZIONE ACQUISTO</h2>";

echo "Gioco richiesto: " . $giocoScelto . "<br>";
echo "Quantità richiesta: " . $quantitaRichiesta . "<br>";


// ==========================================================
// 11. RICERCA DEL VIDEOGIOCO
// ==========================================================

// In questa versione del foreach recuperiamo
// sia l'indice sia il contenuto dell'elemento.

// $indice rappresenta la posizione nell'array.
// $gioco rappresenta il videogioco corrente.

foreach ($catalogo as $indice => $gioco)
{
    // L'operatore === confronta sia il valore
    // sia il tipo di dato delle due variabili.

    if ($gioco["titolo"] === $giocoScelto)
    {
        // Abbiamo trovato il videogioco richiesto.

        $trovato = true;


        // ==================================================
        // 12. CONTROLLO DELLA QUANTITÀ
        // ==================================================

        // is_int verifica se una variabile è un intero.
        // ! rappresenta la negazione logica.
        // || rappresenta l'operatore logico OR.

        // Se almeno una delle condizioni è vera,
        // viene eseguito il blocco di codice.

        if (!is_int($quantitaRichiesta) || $quantitaRichiesta <= 0)
        {
            echo "Errore: quantità non valida.<br>";
        }

        // Controlliamo se il videogioco è esaurito.

        elseif ($gioco["quantita"] == 0)
        {
            echo "Errore: prodotto esaurito.<br>";
        }

        // Controlliamo se abbiamo abbastanza copie
        // per soddisfare la richiesta.

        elseif ($quantitaRichiesta > $gioco["quantita"])
        {
            echo "Errore: quantità insufficiente.<br>";

            echo "Copie disponibili: "
                . $gioco["quantita"] . "<br>";
        }

        // Se tutti i controlli vengono superati,
        // procediamo con l'acquisto.

        else
        {
            // ==============================================
            // 13. CALCOLO DEL PREZZO
            // ==============================================

            // Moltiplichiamo prezzo e quantità.

            $totaleIniziale = $gioco["prezzo"] * $quantitaRichiesta;

            // Salviamo nella variabile $sconto il valore
            // restituito dalla funzione calcolaSconto.

            $sconto = calcolaSconto($totaleIniziale);

            // Passiamo due argomenti alla funzione
            // che calcola il prezzo finale.

            $totaleFinale = calcolaTotale($totaleIniziale, $sconto);

            // Calcoliamo il risparmio del cliente.

            $risparmio = $totaleIniziale - $totaleFinale;


            // ==============================================
            // 14. AGGIORNAMENTO DEL MAGAZZINO
            // ==============================================

            // Modifichiamo direttamente l'array originale
            // utilizzando l'indice recuperato dal foreach.

            // L'operatore -= sottrae un valore
            // dalla variabile e ne aggiorna il contenuto.

            $catalogo[$indice]["quantita"] -= $quantitaRichiesta;

            // L'istruzione precedente equivale a:
            // $catalogo[$indice]["quantita"] =
            // $catalogo[$indice]["quantita"] - $quantitaRichiesta;


            // ==============================================
            // 15. STAMPA DELLO SCONTRINO
            // ==============================================

            echo "<hr>";
            echo "<h2>SCONTRINO</h2>";

            echo "Videogioco: "
                . $gioco["titolo"] . "<br>";

            echo "Quantità acquistata: "
                . $quantitaRichiesta . "<br>";

            // number_format permette di formattare i numeri.
            // 2 indica il numero di cifre decimali.
            // La virgola separa i decimali.
            // Il punto separa le migliaia.

            echo "Prezzo unitario: "
                . number_format($gioco["prezzo"], 2, ",", ".")
                . " €<br>";

            echo "Totale iniziale: "
                . number_format($totaleIniziale, 2, ",", ".")
                . " €<br>";

            echo "Sconto applicato: "
                . $sconto . "%<br>";

            echo "Risparmio: "
                . number_format($risparmio, 2, ",", ".")
                . " €<br>";

            echo "<strong>Totale finale: "
                . number_format($totaleFinale, 2, ",", ".")
                . " €</strong><br>";

            echo "Quantità rimanente: "
                . $catalogo[$indice]["quantita"] . "<br>";

            echo "<hr>";
        }

        // break interrompe l'esecuzione del ciclo.
        // Una volta trovato il prodotto possiamo
        // interrompere la ricerca.

        break;
    }
}


// ==========================================================
// 16. CONTROLLO DEL PRODOTTO INESISTENTE
// ==========================================================

// Se la variabile $trovato è ancora false significa
// che il prodotto non è presente nel catalogo.

// !$trovato equivale a verificare $trovato === false.

if (!$trovato)
{
    echo "Errore: videogioco non trovato.<br>";
}


// ==========================================================
// 17. VISUALIZZAZIONE DEL MAGAZZINO AGGIORNATO
// ==========================================================

// Riutilizziamo la funzione creata precedentemente.
// In questo modo evitiamo di duplicare il codice.

echo "<h2>MAGAZZINO AGGIORNATO</h2>";

mostraCatalogo($catalogo);


// ==========================================================
// 18. ANALISI STATISTICA DEL MAGAZZINO
// ==========================================================

// Richiamiamo tutte le funzioni di analisi
// e salviamo i risultati in apposite variabili.

$piuCostoso = trovaPiuCostoso($catalogo);

$menoCostoso = trovaMenoCostoso($catalogo);

$valoreMagazzino = calcolaMagazzino($catalogo);

$numeroCopie = contaCopie($catalogo);

// count restituisce il numero di elementi
// presenti all'interno di un array.

$numeroTitoli = count($catalogo);


// ==========================================================
// 19. STAMPA DEL REPORT FINALE
// ==========================================================

echo "<h2>REPORT FINALE MAGAZZINO</h2>";

echo "Numero di titoli differenti: "
    . $numeroTitoli . "<br>";

echo "Numero totale di copie: "
    . $numeroCopie . "<br>";

echo "Videogioco più costoso: "
    . $piuCostoso["titolo"]
    . " - " . $piuCostoso["prezzo"] . " €<br>";

echo "Videogioco meno costoso: "
    . $menoCostoso["titolo"]
    . " - " . $menoCostoso["prezzo"] . " €<br>";

echo "Valore totale del magazzino: "
    . number_format($valoreMagazzino, 2, ",", ".")
    . " €<br>";

echo "<hr>";

echo "<h3>FINE DEL PROGRAMMA</h3>";

?>