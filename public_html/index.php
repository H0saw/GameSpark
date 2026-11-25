<?php
require_once __DIR__ . '/header.php';
?>

<div class="home-layout">

    <!-- Linkerkant -->
    <aside class="sidebar">

        <button class="add-game">+ Add Game</button>

        <div class="sidebar-content">
            <button class="sidebar-button">welcome</button>
            <button class="sidebar-button active">recent</button>

            <div class="recent-game">
                <div class="small-placeholder"></div>

                <div>
                    <strong>Terraria</strong>
                    <p>PC, PS, XBOX</p>
                    <p>10/10</p>
                </div>

                <button class="select-button">select</button>
            </div>

            <div class="recent-game">
                <div class="small-placeholder"></div>

                <div>
                    <strong>Deepwoken</strong>
                    <p>PC, PS4</p>
                    <p>10/10</p>
                </div>

                <button class="select-button">select</button>
            </div>
        </div>

    </aside>


    <!-- Middelste gedeelte -->
    <section class="game-details">

        <div class="details-card">

            <button class="close-button">X</button>

            <div class="game-information">
                <div class="large-placeholder"></div>

                <div class="game-rating">
                    <p>PC, PS4</p>
                    <p>10/10</p>
                    <p>13+</p>
                </div>
            </div>

            <h2>Deepwoken</h2>

            <div class="description">
                <p>
                    Deepwoken is a difficult game with permanent character loss.
                    Losing progress is a part of the game that should be expected.
                </p>
            </div>

            <div class="description">
                <p>
                    Beste speel ooit<br>
                    Beste exploration ooit<br>
                    Santana is de beste guild
                </p>
            </div>

            <div class="details-buttons">
                <button>Edit</button>
                <button>Delete</button>
            </div>

        </div>

    </section>


    <!-- Rechterkant -->
    <aside class="right-sidebar">

        <button class="add-folder">+ Add Folder</button>

        <div class="library-games">

            <div class="library-game">
                <div class="library-placeholder"></div>
                <p>wil kopen</p>
            </div>

            <div class="library-game">
                <div class="library-placeholder"></div>
                <p>Terraria</p>
            </div>

            <div class="library-game">
                <div class="library-placeholder"></div>
                <p>Deepwoken</p>
            </div>

        </div>

    </aside>

</div>

<?php
require_once __DIR__ . '/footer.php';
?>