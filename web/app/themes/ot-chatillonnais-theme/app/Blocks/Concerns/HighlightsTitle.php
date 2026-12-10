<?php

namespace App\Blocks\Concerns;

/**
 * Titre de bandeau avec mots surlignés entre crochets, ex. « Découvrir [le Châtillonnais] ».
 * La vue affiche [avant, surligné, après], le surligné dans un <span> à fond brun.
 */
trait HighlightsTitle
{
    /**
     * Aide du champ titre.
     */
    protected string $highlightInstructions = 'Mettre entre crochets les mots à surligner, par exemple : Découvrir [le Châtillonnais].';

    /**
     * Découpe le titre autour des mots entre crochets : [avant, surligné, après].
     * Seule la première paire est surlignée ; les crochets des paires suivantes sont retirés,
     * un crochet isolé reste tel quel.
     */
    protected function splitTitle(string $title): array
    {
        $removeBrackets = fn ($text) => preg_replace('/\[([^\]]*)\]/u', '$1', $text);

        if (! preg_match('/\[([^\]]+)\]/u', $title, $match, PREG_OFFSET_CAPTURE)) {
            return [$removeBrackets($title), '', ''];
        }

        [$full, $offset] = $match[0];

        return [
            substr($title, 0, $offset),
            $match[1][0],
            $removeBrackets(substr($title, $offset + strlen($full))),
        ];
    }
}
