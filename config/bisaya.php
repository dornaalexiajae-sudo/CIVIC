<?php

/*
 * Bisaya (Cebuano) lexicon the report intake reads with App\Support\BisayaDictionary.
 * Keys are lower case without accents. Add a word here; no code change is needed.
 */

return [

    /*
     * Hazard words: root => [English meaning, Report::CATEGORIES key or null, weight 1-3].
     * Weight 3 = names the hazard on its own, 2 = strong hint, 1 = weak hint (common in other reports too).
     * A null category marks a "condition" word (damaged, cut, deep): it is understood and translated but
     * does not vote for a category, because it fits every hazard.
     * Inflected forms are matched through the affix lists below ("nabahaan" -> "baha"), and a doubled
     * word counts as its root ("lubaklubak" -> "lubak").
     */
    'lexicon' => [
        // Roads
        'lubak' => ['pothole', 'road', 3],
        'pothole' => ['pothole', 'road', 3],
        'lungag' => ['hole', 'road', 2],
        'bitak' => ['crack', 'road', 2],
        'hukay' => ['dug-up hole or ditch', 'road', 2],
        'aspalto' => ['asphalt', 'road', 2],
        'tulay' => ['bridge', 'road', 2],
        'dalan' => ['road', 'road', 1],
        'kalsada' => ['road', 'road', 1],
        'semento' => ['concrete', 'road', 1],
        'butas' => ['hole', 'road', 2],
        'lapok' => ['mud', 'road', 1],

        // Streetlights
        'streetlight' => ['streetlight', 'streetlight', 3],
        'bombilya' => ['light bulb', 'streetlight', 3],
        'suga' => ['light', 'streetlight', 2],
        'mosiga' => ['to light up', 'streetlight', 2],
        'ilaw' => ['light', 'streetlight', 2],
        'poste' => ['pole', 'streetlight', 2],
        'madulom' => ['dark', 'streetlight', 2],
        'dulom' => ['dark', 'streetlight', 2],
        'ngitngit' => ['pitch dark', 'streetlight', 2],
        'lampara' => ['lamp', 'streetlight', 2],
        'lamp' => ['lamp', 'streetlight', 2],
        'kidlap' => ['flickering', 'streetlight', 2],

        // Drainage
        'kanal' => ['drainage canal', 'drainage', 3],
        'imburnal' => ['sewer', 'drainage', 3],
        'alkantarilya' => ['culvert or sewer', 'drainage', 3],
        'drenahe' => ['drainage', 'drainage', 3],
        'drainage' => ['drainage', 'drainage', 3],
        'sewer' => ['sewer', 'drainage', 3],
        'alulod' => ['gutter or channel', 'drainage', 2],
        'barado' => ['blocked', 'drainage', 2],
        'nabara' => ['blocked', 'drainage', 2],
        'baho' => ['bad smell', 'drainage', 1],
        'baradong' => ['blocked', 'drainage', 2],
        'manhole' => ['manhole', 'drainage', 3],
        'awas' => ['overflow or leak', 'drainage', 2],
        'basura' => ['garbage', 'drainage', 1],

        // Trees
        'kahoy' => ['tree or wood', 'tree', 3],
        'tree' => ['tree', 'tree', 3],
        'sanga' => ['branch', 'tree', 2],
        'punoan' => ['tree trunk', 'tree', 2],
        'natumba' => ['fell down', 'tree', 1],
        'lubi' => ['coconut tree', 'tree', 2],
        'acacia' => ['acacia tree', 'tree', 2],
        'dahon' => ['leaves', 'tree', 1],
        'ugat' => ['root', 'tree', 1],

        // Storms, floods, landslides, earthquakes
        'baha' => ['flood', 'calamity', 3],
        'bagyo' => ['typhoon', 'calamity', 3],
        'linog' => ['earthquake', 'calamity', 3],
        'landslide' => ['landslide', 'calamity', 3],
        'flood' => ['flood', 'calamity', 3],
        'typhoon' => ['typhoon', 'calamity', 3],
        'unos' => ['strong wind or storm', 'calamity', 2],
        'lubog' => ['submerged', 'calamity', 2],
        'ulan' => ['rain', 'calamity', 1],
        'storm' => ['storm', 'calamity', 3],
        'earthquake' => ['earthquake', 'calamity', 3],
        'nahugno' => ['collapsed or caved in', 'calamity', 2],
        'guho' => ['collapse or landslide', 'calamity', 2],
        'bakwit' => ['evacuate', 'calamity', 2],
        'hangin' => ['wind', 'calamity', 1],
        'dalugdog' => ['thunder', 'calamity', 1],
        'kilat' => ['lightning', 'calamity', 1],
        'saka' => ['rise or climb (water level)', 'calamity', 1],

        // Condition words: understood and translated, but they fit every hazard
        'guba' => ['damaged or broken', null, 0],
        'bungkag' => ['broken apart', null, 0],
        'buak' => ['split open', null, 0],
        'putol' => ['cut or snapped', null, 0],
        'bali' => ['broken (a stick, a branch)', null, 0],
        'hulog' => ['fall', null, 0],
        'buslot' => ['hole or leak', null, 0],
        'tabon' => ['cover or lid', null, 0],
        'bukas' => ['open', null, 0],
        'patay' => ['off, or dead', null, 0],
        'palong' => ['put out or switched off', null, 0],
        'lawom' => ['deep', null, 0],
        'dako' => ['big', null, 0],
        'kusog' => ['strong', null, 0],
        'hilig' => ['leaning', null, 0],
        'hugaw' => ['dirty', null, 0],
        'tubig' => ['water', null, 0],
        'kuryente' => ['electricity', null, 0],
        'kable' => ['cable', null, 0],
        'wire' => ['wire', null, 0],
        'delikado' => ['dangerous', null, 0],
        'peligro' => ['danger', null, 0],
        'dali' => ['quickly', null, 0],
    ],

    /*
     * Words that mean someone is hurt or in danger right now: surface form => English meaning.
     * Matched as whole words only ("gisunog" = burned on purpose is not here, "nasunog" = caught fire is).
     * A negator just before one ("walay nasamdan" = nobody hurt) cancels it.
     */
    'urgent' => [
        'sunog' => 'fire',
        'nasunog' => 'caught fire',
        'kalayo' => 'fire',
        'nagdilaab' => 'blazing',
        'nakuryente' => 'electrocuted',
        'nagbuto' => 'exploded',
        'nasamdan' => 'injured',
        'nasamad' => 'injured',
        'namatay' => 'died',
        'nalunod' => 'drowned',
        'nalumos' => 'drowned',
        'naipit' => 'trapped',
        'naaksidente' => 'had an accident',
        'aksidente' => 'accident',
        'disgrasya' => 'accident or mishap',
        'emergency' => 'emergency',
        'nabangga' => 'hit by a vehicle',
        'nabundol' => 'hit by a vehicle',
        'naligsan' => 'run over',
        'nagdugo' => 'bleeding',
        'naospital' => 'taken to hospital',
        'sumabog' => 'exploded',
        'spark' => 'sparking',
        'sparks' => 'sparking',
        'sparking' => 'sparking',
        'electrocuted' => 'electrocuted',
        'injured' => 'injured',
    ],

    /** Words that flip the meaning of an urgent word that follows within three words. */
    'negators' => ['wala', 'walay', 'way', 'wa', 'dili', 'di', 'ayaw', 'no', 'none', 'not'],

    /** Cebuano affixes stripped (up to two rounds) to find the root of an inflected word. */
    'prefixes' => ['naka', 'maka', 'gina', 'nag', 'mag', 'pag', 'ga', 'gi', 'mi', 'ni', 'na', 'ma', 'mo', 'ka', 'pa', 'i'],
    'suffixes' => ['han', 'hon', 'an', 'on', 'ha', 'hi'],

    /** The best category must score at least this much, and beat the runner-up by at least the margin. */
    'min_score' => 3,
    'margin' => 2,
];
