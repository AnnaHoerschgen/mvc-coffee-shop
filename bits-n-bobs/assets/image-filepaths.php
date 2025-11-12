<?php
    function returnPaths() {
        $baseDir = __DIR__ . "/images/";

        $filepaths = [
            "artful" => "{$baseDir}artful.jpeg",
            "broken_spawn" => "{$baseDir}broken spawn.jpg",
            "cyberghost" => "{$baseDir}cyberghost.png",
            "devesto" => "{$baseDir}devesto.webp",
            "flowers" => "{$baseDir}flowers_new.jpg",
            "glitchfang" => "{$baseDir}glitchfang.png",
            "griefer" => "{$baseDir}griefer.webp",
            "gunslinger" => "{$baseDir}gunslinger.png",
            "houdini" => "{$baseDir}houdini.png",
            "iTrapped" => "{$baseDir}iTrapped.png",
            "jane_doe" => "{$baseDir}jane doe.png"
        ];

        return $filepaths;
    }
?>