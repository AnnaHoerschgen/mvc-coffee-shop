<?php
require "/../bits-n-bobs/assets/image-filepaths.php";

function createListItem($name, $imgSrc, $description) {
    $name = htmlspecialchars($name);
    $description = htmlspecialchars($description);

    return `
        <li>
            <h3>{$name}</h3>
            <img src=\"{$imgSrc}\" alt=\"{$name}'s profile\">
            <p>{$description}</p>
        <li>
    `;
}

$images = returnPaths();
?>

<div id="specials">
    <h2>Specials</h2>
    <p><em>Be sure to check back for our character-inspired specials!</em></p>
    <br>

    <h2><strong>CURRENT SPECIALS</strong></h2>
    <ul>
        <?php
            echo(createListItem(
                "Archon's Boost",
                $images['glitchfang'],
                "A frappe based on the mutant script called Archon Thorson, otherwise known as \"Glitchfang\". A bold, teal-colored drink that tastes like dreamy lavender, topped with whipped cream and various fruits."
            ));

            echo(createListItem(
                "The Whistle",
                $images['flowers'],
                "A stark black coffee with subtle floral undertones, sparsely integrating bright crimson cherry swirls within the drink to provide contrast. Inspired by פרחים from VibingLeaf's \"Whistle Occurence\" series."
            ));

            echo(createListItem(
                "Abyssal Tea",
                $images['sebastian'],
                "Coconut-flavored tea in a stunning shade of cerulean, with bright blue tapioca pearls at the bottom. Based on the character Sebastian Solace from the game \"Pressure\"."
            ));

            echo(createListItem(
                "Bloxy Blend",
                $images['noob'],
                "Based on the classic Noob, this dirty soda is a combination of cola and coffee, guaranteed to give you an extra energy boost to push through even the hardest learning curves."
            ));

            echo(createListItem(
                "5ubj3c7_5p3c1al",
                $images['subject0'],
                "A bright white milkshake that tastes like birthday cake. Based on Subject_0 from the game \"Party.exe\"."
            ));

            echo(createListItem(
                "Croiss-art",
                $images['artful'],
                "A black-and-white swirled croissant, flavored to be part black licorice and part vanilla. Inspired by Artful from the game \"Die of Death\"."
            ));
        ?>
    </ul>
</div>