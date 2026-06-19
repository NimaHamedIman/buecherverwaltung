# Bücherverwaltung

Eine einfache Webanwendung zur Verwaltung von Büchern, Autoren und Kategorien.

## Beschreibung

Mit dieser Anwendung kann man Bücher anlegen, bearbeiten und löschen.
Jedes Buch kann einem Autor und einer Kategorie zugeordnet werden.
Außerdem gibt es eine Bewertung (1-5 Sterne) und einen Lesestatus.
Die Daten werden in einer SQLite-Datenbank gespeichert.

## Funktionen

- Bücher anlegen, bearbeiten und löschen
- Autoren anlegen und löschen
- Kategorien anlegen und löschen
- Bücherübersicht mit Autor- und Kategoriename
- Sternebewertung (1 bis 5)
- Lesestatus: möchte lesen / am Lesen / gelesen
- Suche nach Buchtitel

## Voraussetzungen

- PHP 8.0 oder höher
- PHP-Erweiterung: pdo_sqlite (standardmäßig aktiviert)
- Internetverbindung (für Pico CSS via CDN)

## Installation mit XAMPP

1. Projektordner in den htdocs-Ordner kopieren:
   ```
   C:\xampp\htdocs\buecherverwaltung
   ```

2. XAMPP starten und Apache aktivieren

3. Im Browser öffnen:
   ```
   http://localhost/buecherverwaltung/index.php
   ```

## Installation mit PHP Built-in Server

1. Terminal öffnen und in den Projektordner wechseln:
   ```
   cd buecherverwaltung
   ```

2. PHP-Server starten:
   ```
   php -S localhost:8000
   ```

3. Im Browser öffnen:
   ```
   http://localhost:8000/index.php
   ```

## Datenbankeinrichtung

Die Datenbank wird automatisch beim ersten Aufruf erstellt.
Die Datei `database.sqlite` wird im Projektordner angelegt.
Es sind keine weiteren Schritte notwendig.

## Tabellen

- **categories** — Buchkategorien (z. B. Roman, Sachbuch)
- **authors** — Autoren mit Name und E-Mail
- **books** — Bücher mit Titel, Jahr, Autor, Kategorie, Bewertung und Status
