/* =====================================================
   ELEMENTS HTML
===================================================== */

const board =
    document.getElementById("board");

const timerEl =
    document.getElementById("timer");

const movesEl =
    document.getElementById("moves");

const pairStatusEl =
    document.getElementById("pairStatus");

const overlay =
    document.getElementById("overlay");

const resultIcon =
    document.getElementById("resultIcon");

const resultTitle =
    document.getElementById("resultTitle");

const resultText =
    document.getElementById("resultText");

const resultTime =
    document.getElementById("resultTime");

const startBtn =
    document.getElementById("startBtn");

const restartBtn =
    document.getElementById("restartBtn");

const playAgainBtn =
    document.getElementById("playAgainBtn");

const winnerForm =
    document.getElementById("winnerForm");

const winnerName =
    document.getElementById("winnerName");

const winnerPhone =
    document.getElementById("winnerPhone");

const saveWinnerBtn =
    document.getElementById("saveWinnerBtn");

const saveMessage =
    document.getElementById("saveMessage");


/* =====================================================
   CONFIGURATION
===================================================== */

const GAME_TIME = 45;

const bottleImage =
    "assets/img.png";


/*
 * Fichier JSON contenant les distracteurs
 */

const distractorsFile =
    "distractors.json";


/* =====================================================
   VARIABLES
===================================================== */

let cards = [];

let first = null;

let second = null;

let lock = true;

let moves = 0;

let matched = 0;

let seconds = GAME_TIME;

let interval = null;

let shuffleInterval = null;

let started = false;

let winnerSaved = false;


/*
 * Les données seront chargées
 * depuis distractors.json
 */

let distractors = [];


/* =====================================================
   CHARGER LES DISTRACTEURS JSON
===================================================== */

async function loadDistractors() {

    try {

        const response =
            await fetch(distractorsFile, {
                cache: "no-store"
            });


        if (!response.ok) {

            throw new Error(
                `Erreur HTTP ${response.status}`
            );

        }


        const data =
            await response.json();


        /*
         * Vérifier que le JSON
         * contient bien un tableau
         */

        if (!Array.isArray(data)) {

            throw new Error(
                "distractors.json doit contenir un tableau."
            );

        }


        /*
         * Vérifier les données
         */

        distractors =
            data.filter(item => {

                return (
                    item &&
                    typeof item.id === "string" &&
                    typeof item.name === "string" &&
                    typeof item.image === "string"
                );

            });


        /*
         * Vérifier qu'il reste
         * suffisamment de distracteurs
         */

        if (distractors.length === 0) {

            throw new Error(
                "Aucun distracteur valide trouvé dans distractors.json."
            );

        }


        console.log(
            "✅ Distracteurs chargés :",
            distractors
        );


        return true;

    } catch (error) {

        console.error(
            "❌ Erreur chargement distractors.json :",
            error
        );


        distractors = [];


        return false;

    }

}


/* =====================================================
   MELANGE
===================================================== */

function shuffle(array) {

    const result =
        [...array];


    for (
        let i = result.length - 1;
        i > 0;
        i--
    ) {

        const j =
            Math.floor(
                Math.random() * (i + 1)
            );


        [
            result[i],
            result[j]
        ] =
        [
            result[j],
            result[i]
        ];

    }


    return result;

}


/* =====================================================
   DECK
===================================================== */

function buildDeck() {

    /*
     * PAIRE GAGNANTE
     */

    const winningPair = [

        {
            id: "WORLD",
            world: true
        },

        {
            id: "WORLD",
            world: true
        }

    ];


    /*
     * DISTRACTEURS
     *
     * Chaque distracteur
     * apparaît deux fois.
     */

    const otherPairs =
        distractors.flatMap(
            (item, index) => [

                {
                    id: "D" + index,
                    world: false,
                    distractor: item
                },

                {
                    id: "D" + index,
                    world: false,
                    distractor: item
                }

            ]
        );


    /*
     * Mélange complet
     */

    return shuffle([

        ...winningPair,

        ...otherPairs

    ]);

}


/* =====================================================
   WORLD COLA
===================================================== */

function bottleArt(item) {

    /*
     * Si c'est la paire gagnante
     */

    if (item.world) {

        return `

            <div class="product-art">

                <img
                    class="real-bottle"
                    src="${bottleImage}"
                    alt="World Cola"
                    draggable="false"
                >

            </div>

        `;

    }


    /*
     * Sinon afficher le distracteur
     */

    return distractorArt(
        item.distractor
    );

}


/* =====================================================
   DISTRACTEUR
===================================================== */

function distractorArt(item) {

    return `

        <div class="product-art distractor-art">

            <img
                src="${item.image}"
                class="distractor-image"
                alt="${item.name}"
                draggable="false"
            >

        </div>

    `;

}


/* =====================================================
   RENDRE LES CARTES
===================================================== */

function render() {

    /*
     * Vider le plateau
     */

    board.innerHTML = "";


    /*
     * Construire un nouveau deck
     */

    cards =
        buildDeck();


    /*
     * Créer chaque carte
     */

    cards.forEach(
        (item, index) => {

            const card =
                document.createElement(
                    "button"
                );


            card.className =
                "card";


            card.type =
                "button";


            card.setAttribute(
                "aria-label",
                "Carte " + (index + 1)
            );


            /*
             * Identifiant directement
             * sur la carte HTML.
             */

            card.dataset.cardId =
                item.id;


            card.dataset.world =
                item.world
                    ? "true"
                    : "false";


            /*
             * HTML de la carte
             */

            card.innerHTML = `

                <div class="card-inner">

                    <div class="face back">

                        <div class="back-logo">

                            <img
                                src="assets/back-logo.png"
                                alt=""
                                draggable="false"
                            >

                        </div>

                    </div>


                    <div
                        class="face front
                        ${item.world ? "world" : ""}"
                    >

                        ${bottleArt(item)}

                    </div>

                </div>

            `;


            /*
             * POINTERUP
             *
             * Compatible :
             * - souris
             * - tactile
             * - Android
             * - iPhone
             */

            card.addEventListener(
                "pointerup",
                function(event) {

                    event.preventDefault();

                    flip(card);

                },
                {
                    passive: false
                }
            );


            /*
             * Ajouter au plateau
             */

            board.appendChild(card);

        }
    );

}


/* =====================================================
   RESET
===================================================== */

function resetStats() {

    moves = 0;

    matched = 0;

    seconds = GAME_TIME;

    first = null;

    second = null;

    lock = true;

    started = false;

    winnerSaved = false;


    /*
     * Affichage statistiques
     */

    movesEl.textContent =
        "0";


    pairStatusEl.textContent =
        "0 / 1";


    timerEl.textContent =
        "00:" +
        String(GAME_TIME)
            .padStart(2, "0");


    /*
     * Formulaire gagnant
     */

    winnerForm.classList.add(
        "hidden"
    );


    winnerName.value =
        "";

    winnerPhone.value =
        "";


    winnerName.disabled =
        false;

    winnerPhone.disabled =
        false;


    /*
     * Message
     */

    saveMessage.textContent =
        "";

    saveMessage.className =
        "";


    /*
     * Bouton
     */

    saveWinnerBtn.disabled =
        false;


    saveWinnerBtn.textContent =
        "ENREGISTRER MON GAIN";


    /*
     * Bouton rejouer
     */

    playAgainBtn.style.display =
        "none";

}


/* =====================================================
   DEMARRER LE JEU
===================================================== */

async function startGame() {

    /*
     * Nettoyer les anciens timers
     */

    clearInterval(interval);

    clearInterval(shuffleInterval);


    /*
     * Fermer overlay
     */

    overlay.classList.add(
        "hidden"
    );


    /*
     * Réinitialiser
     */

    resetStats();


    /*
     * Charger le JSON
     *
     * Si déjà chargé, on ne recharge pas.
     */

    if (distractors.length === 0) {

        const loaded =
            await loadDistractors();


        if (!loaded) {

            alert(
                "Impossible de charger les images du jeu.\n\n" +
                "Vérifiez que le fichier distractors.json " +
                "est bien présent."
            );


            overlay.classList.remove(
                "hidden"
            );


            return;

        }

    }


    /*
     * Construire le plateau
     */

    render();


    /*
     * Démarrage
     */

    started = true;

    lock = false;


    /*
     * TIMER
     */

    interval =
        setInterval(
            () => {

                if (!started) {

                    return;

                }


                seconds--;


                timerEl.textContent =
                    "00:" +
                    String(
                        Math.max(
                            seconds,
                            0
                        )
                    ).padStart(
                        2,
                        "0"
                    );


                /*
                 * Temps écoulé
                 */

                if (seconds <= 0) {

                    seconds = 0;

                    endGame(false);

                }

            },
            1000
        );


    /*
     * MÉLANGE TOUTES LES 4 SECONDES
     */

    shuffleInterval =
        setInterval(
            () => {

                if (
                    started &&
                    !lock &&
                    !first &&
                    !second
                ) {

                    shuffleCardsOnBoard();

                }

            },
            4000
        );

}


/* =====================================================
   MELANGER VISUELLEMENT
===================================================== */

function shuffleCardsOnBoard() {

    /*
     * Ne pas mélanger pendant
     * une sélection de deux cartes
     */

    if (
        lock ||
        first ||
        second ||
        !started
    ) {

        return;

    }


    /*
     * Récupérer les cartes présentes
     */

    const cardElements =
        [
            ...board.querySelectorAll(
                ".card"
            )
        ];


    /*
     * Mélanger
     */

    const shuffled =
        shuffle(cardElements);


    /*
     * Remettre dans le DOM
     */

    shuffled.forEach(
        card => {

            board.appendChild(
                card
            );

        }
    );

}


/* =====================================================
   RETOURNER UNE CARTE
===================================================== */

function flip(card) {

    /*
     * Vérifications
     */

    if (
        lock ||
        !started ||
        card.classList.contains(
            "flipped"
        ) ||
        card.classList.contains(
            "matched"
        )
    ) {

        return;

    }


    /*
     * Retourner la carte
     */

    card.classList.add(
        "flipped"
    );


    /*
     * PREMIERE CARTE
     */

    if (!first) {

        first = card;

        return;

    }


    /*
     * DEUXIEME CARTE
     */

    second = card;

    moves++;


    movesEl.textContent =
        moves;


    /*
     * Bloquer temporairement
     */

    lock = true;


    /*
     * Récupérer les données
     * directement de la carte.
     *
     * Important après mélange.
     */

    const firstId =
        first.dataset.cardId;

    const secondId =
        second.dataset.cardId;


    const firstWorld =
        first.dataset.world ===
        "true";


    const secondWorld =
        second.dataset.world ===
        "true";


    /*
     * Vérifier après animation
     */

    setTimeout(
        () => {

            /*
             * Même identifiant
             */

            if (
                firstId ===
                secondId
            ) {

                first.classList.add(
                    "matched"
                );


                second.classList.add(
                    "matched"
                );


                /*
                 * PAIRE GAGNANTE
                 */

                if (
                    firstWorld &&
                    secondWorld
                ) {

                    matched = 1;


                    pairStatusEl.textContent =
                        "1 / 1";


                    endGame(true);


                    return;

                }

            }

            /*
             * Mauvaise paire
             */

            else {

                first.classList.remove(
                    "flipped"
                );


                second.classList.remove(
                    "flipped"
                );

            }


            /*
             * Réinitialiser
             */

            first = null;

            second = null;

            lock = false;

        },
        650
    );

}


/* =====================================================
   FIN DU JEU
===================================================== */

function endGame(win) {

    /*
     * Arrêter les timers
     */

    clearInterval(interval);

    clearInterval(shuffleInterval);


    /*
     * Bloquer le jeu
     */

    lock = true;

    started = false;


    /*
     * GAGNE
     */

    if (win) {

        /*
         * Temps utilisé
         */

        const used =
            GAME_TIME -
            seconds;


        /*
         * Résultat
         */

        resultIcon.textContent =
            "🏆";


        resultTitle.textContent =
            "BRAVO !";


        resultText.textContent =
            "Tu as trouvé la paire World Cola !";


        resultTime.textContent =
            `Tu as gagné en ${used} seconde${used > 1 ? "s" : ""}, avec ${moves} coup${moves > 1 ? "s" : ""}.`;


        /*
         * Afficher formulaire
         */

        winnerForm.classList.remove(
            "hidden"
        );


        /*
         * Masquer rejouer
         */

        playAgainBtn.style.display =
            "none";

    }


    /*
     * TEMPS ECOULE
     */

    else {

        resultIcon.textContent =
            "⏰";


        resultTitle.textContent =
            "TEMPS ÉCOULÉ";


        resultText.textContent =
            "La paire gagnante World Cola n’a pas été trouvée à temps.";


        resultTime.textContent =
            `Tu as joué ${moves} coup${moves > 1 ? "s" : ""}.`;


        /*
         * Cacher formulaire
         */

        winnerForm.classList.add(
            "hidden"
        );


        /*
         * Afficher rejouer
         */

        playAgainBtn.style.display =
            "block";

    }


    /*
     * Petit délai pour laisser
     * l'animation se terminer.
     */

    setTimeout(
        () => {

            overlay.classList.remove(
                "hidden"
            );

        },
        250
    );

}


/* =====================================================
   ENREGISTRER LE GAGNANT
===================================================== */

saveWinnerBtn.addEventListener(
    "click",
    async function(event) {

        event.preventDefault();


        /*
         * Éviter double enregistrement
         */

        if (winnerSaved) {

            return;

        }


        /*
         * Récupérer les données
         */

        const nom =
            winnerName.value.trim();


        const telephone =
            winnerPhone.value.trim();


        /*
         * VALIDATION NOM
         */

        if (!nom) {

            saveMessage.textContent =
                "Veuillez saisir votre nom.";


            saveMessage.className =
                "error";


            winnerName.focus();


            return;

        }


        /*
         * VALIDATION TELEPHONE
         */

        if (!telephone) {

            saveMessage.textContent =
                "Veuillez saisir votre numéro.";


            saveMessage.className =
                "error";


            winnerPhone.focus();


            return;

        }


        /*
         * Vérification 8 chiffres
         */

        if (
            !/^[0-9]{8}$/.test(
                telephone
            )
        ) {

            saveMessage.textContent =
                "Le numéro doit contenir exactement 8 chiffres.";


            saveMessage.className =
                "error";


            winnerPhone.focus();


            return;

        }


        /*
         * TEMPS UTILISE
         */

        const temps =
            GAME_TIME -
            seconds;


        /*
         * Désactiver bouton
         */

        saveWinnerBtn.disabled =
            true;


        saveWinnerBtn.textContent =
            "ENREGISTREMENT...";


        try {

            /*
             * Envoyer au PHP
             */

            const response =
                await fetch(
                    "save_winner.php",
                    {

                        method: "POST",

                        headers: {

                            "Content-Type":
                                "application/json",

                            "Accept":
                                "application/json"

                        },

                        body:
                            JSON.stringify({

                                nom:
                                    nom,

                                telephone:
                                    telephone,

                                temps:
                                    temps,

                                coups:
                                    moves

                            })

                    }
                );


            /*
             * Lire d'abord
             * la réponse en texte.
             *
             * Cela évite les problèmes
             * JSON Safari/PHP.
             */

            const text =
                await response.text();


            console.log(
                "Réponse save_winner.php :",
                text
            );


            /*
             * Transformer en JSON
             */

            let data;


            try {

                data =
                    JSON.parse(
                        text
                    );

            } catch (jsonError) {

                console.error(
                    "Réponse PHP invalide :",
                    text
                );


                throw new Error(
                    "Le serveur a retourné une réponse invalide."
                );

            }


            /*
             * Erreur serveur
             */

            if (
                !response.ok ||
                !data.success
            ) {

                throw new Error(
                    data.message ||
                    "Erreur lors de l'enregistrement."
                );

            }


            /*
             * SUCCES
             */

            winnerSaved =
                true;


            saveMessage.textContent =
                "✅ Votre gain a été enregistré avec succès !";


            saveMessage.className =
                "success";


            saveWinnerBtn.textContent =
                "GAIN ENREGISTRÉ";


            winnerName.disabled =
                true;


            winnerPhone.disabled =
                true;


            /*
             * Afficher bouton rejouer
             */

            playAgainBtn.style.display =
                "block";

        }


        catch (error) {

            console.error(
                "Erreur :",
                error
            );


            saveMessage.textContent =
                "❌ " +
                (
                    error.message ||
                    "Erreur lors de l'enregistrement."
                );


            saveMessage.className =
                "error";


            saveWinnerBtn.disabled =
                false;


            saveWinnerBtn.textContent =
                "ENREGISTRER MON GAIN";

        }

    }
);


/* =====================================================
   BOUTON COMMENCER
===================================================== */

startBtn.addEventListener(
    "click",
    function() {

        startGame();

    }
);


/* =====================================================
   BOUTON REJOUER
===================================================== */

playAgainBtn.addEventListener(
    "click",
    function() {

        startGame();

    }
);


/* =====================================================
   RESTART SI PRESENT
===================================================== */

if (restartBtn) {

    restartBtn.addEventListener(
        "click",
        function() {

            startGame();

        }
    );

}


/* =====================================================
   EMPECHER LE DRAG DES IMAGES
===================================================== */

document.addEventListener(
    "dragstart",
    function(event) {

        if (
            event.target &&
            event.target.tagName ===
            "IMG"
        ) {

            event.preventDefault();

        }

    }
);


/* =====================================================
   EMPECHER LE MENU CONTEXTUEL
   SUR LES CARTES
===================================================== */

board.addEventListener(
    "contextmenu",
    function(event) {

        event.preventDefault();

    }
);


/* =====================================================
   AFFICHAGE INITIAL
===================================================== */

async function initGame() {

    /*
     * Réinitialiser les statistiques
     */

    resetStats();


    /*
     * Charger distractors.json
     */

    const loaded =
        await loadDistractors();


    /*
     * Si le JSON est chargé,
     * afficher les cartes.
     */

    if (loaded) {

        render();

    }

}


/*
 * Lancer l'initialisation
 */

initGame();