<div class="question-box">

    <b>1. Vul je voor- en achternaam in *</b>
    <label>
        <input type="text" name="naam" placeholder="Voor- en achternaam" required>
    </label><br>
    <b>2. Welke klas zit je? *</b>
    <label>
        <input type="text" name="klas" required>
    </label><br>
    <?php
    require_once 'auth.php';

    $options = [
        "nooit",
        "soms",
        "regelmatig",
        "vaak (altijd)"
    ];

    $tables = [
        "3. Reactie-inhibitie" => [
            "Ik gedraag me impulsief (bijv. roep zomaar door de klas, kan moeilijk op mijn beurt wachten).",
            "Ik krijg problemen omdat ik teveel praat tijdens de les.",
            "Ik zeg dingen zonder eerst na te denken."
        ],

        "4. Werkgeheugen" => [
            "Ik zeg 'ik doe het later wel' en vergeet het vervolgens.",
            "Ik vergeet huiswerkopdrachten en laat papierwerk vaak in mijn tas zitten.",
            "Ik raak mijn spullen kwijt of leg ze op de verkeerde plaats, bijvoorbeeld jas, sportmaterialen, sleutels, enzovoort."
        ],
        "5. Emotieregulatie" => [
            "Ik erger mij als mijn huiswerk te moeilijk of te onduidelijk is.",
            "Ik word snel boos of raak snel geïrriteerd, om kleine dingen.",
            "Ik ben snel van slag als dingen niet gaan zoals gepland of verwacht."
        ],
        "6. Volgehouden aandacht" => [
            "Ik heb moeite met concentreren; ben snel afgeleid.",
            "Ik heb al snel geen zin meer voordat mijn huiswerk of andere taken klaar zijn.",
            "Ik heb problemen om net zo lang door te werken aan huiswerk of huishoudelijke klusjes tot ze af zijn."
        ],
        "7. Taakinitiatie" => [
            "Ik stel huiswerk of huishoudelijke klusjes tot het laatste toe uit.",
            "Ik vind het moeilijk om leuke activiteiten uit te stellen om aan mijn huiswerk te beginnen.",
            "Ik moet er vaak aan herinnerd worden om aan schoolwerk of huishoudelijke klusjes te beginnen."
        ],
        "8. Planning/Prioritering" => [
            "Ik vind het moeilijk om aan grote opdrachten te beginnen (weten wat ik eerst moet doen, wat daarna, enzovoort).",
            "Ik heb moeite met het stellen van prioriteiten (wat is het belangrijkst) als ik veel moet doen.",
            "Ik raak gestrest door lange termijn projecten of grote huiswerk opdrachten."
        ],
        "9. Organisatie" => [
            "Mijn tas/rugzak met aantekeningen zijn een rommeltje.",
            "Mijn bureau thuis en op school zijn rommelig.",
            "Ik heb moeite om mijn slaapkamer en kluisje op school opgeruimd te houden."
        ],
        "10. Timemanagement" => [
            "Ik vind het moeilijk om in te schatten hoe lang iets duurt (bijvoorbeeld het maken van huiswerk).",
            "Ik krijg mijn huiswerk vaak 's avonds niet af en haast me dan om het vlak voor de les af te krijgen.",
            "Het kost me veel moeite om op tijd ergens klaar voor te zijn (bijvoorbeeld op tijd op school komen of op afspraken)."
        ],
        "11. Flexibiliteit" => [
            "Als het me niet lukt een probleem op te lossen, vind ik het moeilijk een andere aanpak te bedenken.",
            "Ik vind het moeilijk met veranderingen om te gaan (bijv. wijziging lesrooster).",
            "Ik heb moeite met open huiswerkopdrachten (zelf een onderwerp bedenken voor een verslag of een vrije opdracht)."
        ],
        "12. Metacognitie" => [
            "Ik weet niet goed hoe ik het beste kan studeren.",
            "Ik controleer mijn huiswerk/verslag/toets niet op fouten.",
            "Ik evalueer mijn huiswerk/manier van leren niet en verander mijn aanpak niet om mijzelf te verbeteren (bijv. een toets inzien en leren van gemaakte fouten)."
        ],
        "13. Doelgericht doorzettingsvermogen" => [
            "Het lukt me maar niet om geld te sparen om iets te kopen wat ik graag wil hebben.",
            "Ik zie niet in waarom ik goede cijfers moet halen om een lange termijndoel te realiseren.",
            "Als ik moet studeren en er iets leuks te doen is, vind ik het moeilijk om mezelf te dwingen om te gaan studeren."
        ]
    ];

    $questionNumber = 1;

    foreach ($tables as $title => $questions):
    ?>

        <b><?= $title ?> *</b>

        <div class="opties">

            <table class="question-table" border="1" cellpadding="5" cellspacing="0">

                <tr>
                    <th></th>

                    <?php foreach ($options as $option): ?>
                        <th><?= $option ?></th>
                    <?php endforeach; ?>

                </tr>

                <?php foreach ($questions as $question): ?>

                    <tr>

                        <td><?= $question ?></td>

                        <?php foreach ($options as $value => $option): ?>

                            <td>
                                <input
                                    type="radio"
                                    name="question<?= $questionNumber ?>"
                                    value="<?= $value ?>"
                                    required>
                            </td>

                        <?php endforeach; ?>

                    </tr>

                    <?php $questionNumber++; ?>

                <?php endforeach; ?>

            </table>

        </div>

        <br><br>

    <?php endforeach; ?>

</div>