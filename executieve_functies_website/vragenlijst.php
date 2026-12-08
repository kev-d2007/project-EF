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