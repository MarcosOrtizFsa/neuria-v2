<?php

namespace App\Support;

class EditorialBriefOptions
{
    /** @var array<string, string> */
    public const TEXT_TYPES = [
        'CRONICA' => 'Crónica',
        'REPORTAJE' => 'Reportaje',
        'EDITORIAL' => 'Editorial',
        'OPINION' => 'Opinión',
        'NOTICIA' => 'Noticia',
        'ANALISIS' => 'Análisis',
        'CRITICA' => 'Crítica',
    ];

    /** @var array<string, string> */
    public const TONES = [
        'IRONICO' => 'Irónico',
        'SARCASTICO' => 'Sarcástico',
        'HUMORISTICO' => 'Humorístico',
        'SEVERO' => 'Severo',
        'CONTUNDENTE' => 'Contundente',
        'POLEMICO' => 'Polémico',
        'PROVOCADOR' => 'Provocador',
        'ELOGIOSO' => 'Elogioso',
        'NEUTRAL' => 'Neutral',
    ];

    /** @var array<string, string> */
    public const LANGUAGE_LEVELS = [
        'INTELECTUAL' => 'Intelectual',
        'CULTO' => 'Culto',
        'DIRECTO' => 'Directo',
        'LLANO' => 'Llano',
        'COLOQUIAL' => 'Coloquial',
        'INFORMAL' => 'Informal',
    ];

    /** @var array<string, string> */
    public const LENGTHS = [
        'SHORT' => '60 a 150 palabras',
        'MEDIUM' => '150 a 250 palabras',
        'LONG' => '300 a 600 palabras',
    ];

    /** @var array<string, string> */
    public const PARAGRAPH_FORMATS = [
        'SHORT_PARAGRAPHS' => 'Párrafos cortos',
        'CONTINUOUS' => 'Texto continuo',
        'SUBHEADINGS' => 'Secciones con subtítulos',
    ];

    /** @var array<string, string> */
    public const CITATION_STYLES = [
        'NONE' => 'No citar fuentes',
        'FOOTER' => 'Fuentes al pie de la nota',
        'INLINE' => 'Fuentes integradas en el texto',
        'QUOTES' => 'Citas textuales entre comillas y atribuidas',
    ];
}
