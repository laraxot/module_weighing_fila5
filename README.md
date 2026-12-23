# Weighing

**Pesatura generica per l'ecosistema Laraxot: bilance e ticket di pesata lordo, tara e netto.**

Il modulo integra le bilance con driver TCP ASCII, manuale e fake per i test, e produce ticket di pesata (lordo/tara/netto) allegabili a qualsiasi modello dell'applicazione ospite.

## Struttura

Modulo nwidart/laravel-modules standard: `app/`, `config/`, `database/`,
`lang/`, `routes/`, `tests/`. Nessuna dipendenza esterna oltre PHP, come dichiarato in `composer.json`.

## Documentazione

- [Indice della documentazione](docs/README.md)

## Sviluppo

- Branch di lavoro: `dev`
- Stack: Laravel 13, Filament 5, PHP

## Contribuire

Apri una issue su [GitHub](https://github.com/laraxot/module_weighing_fila5/issues)
per proporre modifiche.

## Licenza

MIT, come dichiarato in `composer.json`.

## Confini
Bilance e ticket di pesata allegabili ad altri modelli: conferimenti e registro rifiuti restano in Roosko/Waste.

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).
