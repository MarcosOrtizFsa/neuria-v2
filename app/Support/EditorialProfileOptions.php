<?php

namespace App\Support;

class EditorialProfileOptions
{
    public const RESEARCH_AUTOMATIC = 'AUTOMATIC';

    public const RESEARCH_SOURCES_REQUIRED = 'SOURCES_REQUIRED';

    public const RESEARCH_CONTEXT_ONLY = 'CONTEXT_ONLY';

    /** @var array<string, string> */
    public const TONES = [
        'CLARO' => 'Claro',
        'DIDACTICO' => 'Didáctico',
        'PROFESIONAL' => 'Profesional',
        'INSTITUCIONAL' => 'Institucional',
        'CERCANO' => 'Cercano',
        'CRITICO' => 'Crítico',
        'ANALITICO' => 'Analítico',
        'PERSUASIVO' => 'Persuasivo',
    ];

    /** @var array<string, string> */
    public const STYLES = [
        'INFORMATIVO' => 'Informativo',
        'EXPLICATIVO' => 'Explicativo',
        'INVESTIGATIVO' => 'Investigativo',
        'OPINION' => 'Opinión',
        'SERVICIO' => 'Servicio y prevención',
        'INSTITUCIONAL' => 'Institucional',
    ];

    /** @var array<string, string> */
    public const CONTENT_TYPES = [
        'NOTICIA' => 'Noticia',
        'OPINION' => 'Nota de opinión',
        'ANALISIS' => 'Análisis',
        'SERVICIO' => 'Prevención o servicio',
        'INFORME' => 'Informe',
        'INSTITUCIONAL' => 'Contenido institucional',
        'GENERAL' => 'Contenido general o recordatorio',
    ];

    /** @var array<string, string> */
    public const RESEARCH_POLICIES = [
        self::RESEARCH_AUTOMATIC => 'Investigar automáticamente y producir una nota útil',
        self::RESEARCH_SOURCES_REQUIRED => 'Fuentes obligatorias para publicar',
        self::RESEARCH_CONTEXT_ONLY => 'Usar únicamente el contexto proporcionado',
    ];
}
