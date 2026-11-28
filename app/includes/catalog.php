<?php
// Presentation-only catalogue metadata (author / blurb / reader excerpt),
// keyed by the seeded book id. Kept out of the DB so no schema or seed
// change is needed. Excerpts are original placeholder prose written for
// this project (reader-view filler), not copyrighted book text.
function cv_book_meta($id) {
    static $meta = [
        1 => [
            'author' => 'Robert C. Martin',
            'blurb'  => 'A field guide to writing code that other people — and future you — can actually read, change, and trust.',
        ],
        2 => [
            'author' => 'Andrew Hunt & David Thomas',
            'blurb'  => 'Timeless advice on craft, pragmatism, and the habits that separate working software from software that lasts.',
        ],
        3 => [
            'author' => 'Gamma, Helm, Johnson & Vlissides',
            'blurb'  => 'The catalogue of reusable solutions that gave a generation of engineers a shared vocabulary for design.',
        ],
        4 => [
            'author' => 'Dafydd Stuttard & Marcus Pinto',
            'blurb'  => 'A thorough tour of how web applications are built, how they fail, and how to reason about them rigorously.',
        ],
        5 => [
            'author' => 'Cormen, Leiserson, Rivest & Stein',
            'blurb'  => 'The comprehensive reference that turns algorithms from folklore into a precise, teachable discipline.',
        ],
        6 => [
            'author' => 'Jon Erickson',
            'blurb'  => 'A ground-up look at how programs really run, told through the lens of problem-solving and curiosity.',
        ],
    ];
    return $meta[$id] ?? ['author' => 'Unknown', 'blurb' => ''];
}

// Generic multi-paragraph "first chapter" shown in the reader view.
function cv_book_excerpt($title) {
    $t = htmlspecialchars($title);
    $paras = [
        "There is a particular kind of quiet that settles over a desk late in the evening, when the rest of the building has emptied and the only light left is the one above your own hands. It is in that quiet that most real work is done. Not the loud work of meetings and announcements, but the slow, deliberate work of understanding something well enough to explain it simply.",
        "“{$t}” begins, as the best books do, not with an answer but with a question — and a promise that the question is worth your time. The pages that follow do not rush. They assume you are patient, that you would rather understand one idea completely than collect ten of them half-formed.",
        "You will notice early on that the author trusts you. Difficult things are not hidden behind jargon; they are set down plainly, turned over, and examined from several sides until their shape becomes familiar. By the end of the first chapter you will not have mastered the subject. You will have something better: a reason to keep reading.",
        "So pour something warm, find the lamp with the kindest light, and turn the page. The rest of the shelf can wait.",
    ];
    return $paras;
}
