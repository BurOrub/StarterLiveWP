<?php
/**
 * Testi della finestra "Visualizza dettagli" (pagina Plugin e Aggiornamenti), in italiano e in inglese.
 * Si sceglie la lingua dell'utente: italiano se il suo pannello è in italiano, altrimenti inglese.
 *
 * @package Starter_Live
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'it' => array(
		'description'  => '<p><strong>Orub Live</strong> permette di modificare testi, immagini, video e link <strong>direttamente dal sito</strong>, senza aprire l\'editor e senza toccare il tema.</p>
<h3>Come funziona</h3>
<ol>
<li>Da collegato, in basso al centro (e nella barra nera) compare <strong>✎ Modifica contenuti</strong>.</li>
<li>Passando sopra un elemento lo vedi evidenziato con il suo nome. Clicca, cambia il contenuto e premi <em>Applica</em>: vedi subito il risultato.</li>
<li><em>Salva e chiudi</em> scrive tutte le modifiche insieme; <em>Annulla</em> le scarta.</li>
</ol>
<h3>Cosa si modifica</h3>
<ul>
<li>Testi, immagini, gallerie, video (con la copertina), link, pulsanti e icone dei blocchi di Orub Blocks e dei blocchi normali di WordPress.</li>
<li>Grassetto, corsivo, sottolineato e link nei testi.</li>
<li>Titolo, occhiello e testo di Blog, Negozio, categorie e tag.</li>
<li>Titolo e immagine in evidenza di pagine e articoli.</li>
<li>Prodotti di WooCommerce: descrizioni e immagini.</li>
<li>Schede di Portfolio e Immobili: prezzi, superfici, scelte da elenco e altri campi.</li>
<li>Moduli di contatto (shortcode), con anteprima prima di salvare.</li>
</ul>
<p>Menu, header, footer e impostazioni si cambiano dal pannello. Sul telefono la modifica dal sito è spenta: si usa da tablet in su.</p>
<h3>Sicurezza</h3>
<p>Nessun permesso nuovo: puoi modificare dal sito solo ciò che potresti modificare nel pannello. Ogni salvataggio è controllato e i testi vengono ripuliti prima di essere scritti. Il plugin non usa servizi esterni.</p>
<h3>Il progetto</h3>
<p>Fa parte di <strong>Orub Starter</strong>, il sistema per costruire siti WordPress ideato e sviluppato da <a href="https://buranidenis.com">Denis Burani</a>: Orub Starter Theme, Orub Child Theme e i plugin Orub Blocks, Orub Live, Orub Security e Orub Lingue.</p>',
		'installation' => '<ol>
<li>Con Orub Starter Theme attivo, vai in <em>Aspetto → Installa plugin</em> e installa <strong>Orub Live</strong>.</li>
<li>In alternativa scarica <code>starter-live.zip</code> dall\'ultima release su GitHub e caricalo da <em>Plugin → Aggiungi nuovo → Carica plugin</em>.</li>
<li>Attiva il plugin, apri una pagina del sito da collegato e premi <strong>✎ Modifica contenuti</strong>.</li>
</ol>
<p><strong>Requisiti:</strong> Orub Starter Theme e Orub Blocks, per modificare i blocchi.</p>
<p><strong>Aggiornamenti:</strong> arrivano da GitHub come per un plugin normale, con la notifica in <em>Bacheca → Aggiornamenti</em>.</p>',
		'faq'          => '<h4>Il pulsante "Modifica contenuti" non compare.</h4>
<p>Compare solo a chi può modificare la pagina e solo da tablet o computer. Se usi LiteSpeed Cache, escludi <code>starter-live</code> da Minify, Combine e Delay JS.</p>
<h4>I visitatori vedono qualcosa?</h4>
<p>No. A chi non può modificare non arriva né il pulsante né il codice del plugin.</p>
<h4>Le pagine in cache vengono rovinate?</h4>
<p>No. Per chi può modificare la pagina non viene mai messa in cache; i visitatori vedono la versione normale.</p>
<h4>Posso annullare una modifica salvata?</h4>
<p>Per i blocchi e i testi della pagina sì, dalle revisioni nel pannello, come per le modifiche fatte nell\'editor. I campi delle schede (prezzo, superficie…) non hanno revisioni.</p>',
		'changelog'    => '<h4>0.2.8</h4><ul><li>Barra di modifica e messaggi in inglese quando WordPress non è in italiano.</li></ul><h4>0.2.7</h4><ul><li>Le barre rovesciate (\\) nei testi non si perdono più al salvataggio.</li></ul>
<h4>0.2.6</h4><ul><li>Finestra dei dettagli completa, in italiano e in inglese: descrizione, installazione, domande frequenti e novità.</li></ul>
<h4>0.2.5</h4><ul><li>Nuovo nome Orub Live, con icona e banner.</li></ul>
<h4>0.2.4</h4><ul><li>"Verifica di nuovo" trova subito la versione nuova.</li></ul>
<h4>0.2.3</h4><ul><li>Icone nei blocchi; lo stesso testo in più punti si aggiorna insieme.</li></ul>
<h4>0.2.2</h4><ul><li>Gli aggiornamenti arrivano anche ai siti online installati con git.</li></ul>
<h4>0.2.1</h4><ul><li>Icona nei link e nei pulsanti.</li></ul>
<h4>0.2.0</h4><ul><li>Aggiornamenti da GitHub.</li></ul>
<h4>0.1.0</h4><ul><li>Prima versione.</li></ul>',
	),
	'en' => array(
		'description'  => '<p><strong>Orub Live</strong> lets you edit texts, images, videos and links <strong>straight from the site</strong>, without opening the editor and without touching the theme.</p>
<h3>How it works</h3>
<ol>
<li>When logged in, <strong>✎ Modifica contenuti</strong> appears at the bottom center (and in the admin bar).</li>
<li>Hover an element to see it highlighted with its name. Click it, change the content and press <em>Applica</em>: you see the result right away.</li>
<li><em>Salva e chiudi</em> saves all the changes together; <em>Annulla</em> discards them.</li>
</ol>
<h3>What you can edit</h3>
<ul>
<li>Texts, images, galleries, videos (with their cover), links, buttons and icons of Orub Blocks blocks and of standard WordPress blocks.</li>
<li>Bold, italic, underline and links in texts.</li>
<li>Title, eyebrow and text of Blog, Shop, categories and tags.</li>
<li>Title and featured image of pages and posts.</li>
<li>WooCommerce products: descriptions and images.</li>
<li>Portfolio and Real estate records: prices, surfaces, choices from a list and other fields.</li>
<li>Contact forms (shortcodes), with a preview before saving.</li>
</ul>
<p>Menu, header, footer and settings are changed in the admin. On phones frontend editing is off: use it from tablet up.</p>
<h3>Security</h3>
<p>No new permissions: from the site you can edit only what you could edit in the admin. Every save is checked and texts are cleaned before being written. The plugin uses no external services.</p>
<h3>The project</h3>
<p>Part of <strong>Orub Starter</strong>, the system for building WordPress sites designed and developed by <a href="https://buranidenis.com">Denis Burani</a>: Orub Starter Theme, Orub Child Theme and the Orub Blocks, Orub Live, Orub Security and Orub Lingue plugins.</p>',
		'installation' => '<ol>
<li>With Orub Starter Theme active, go to <em>Appearance → Install Plugins</em> and install <strong>Orub Live</strong>.</li>
<li>Or download <code>starter-live.zip</code> from the latest release on GitHub and upload it in <em>Plugins → Add New → Upload Plugin</em>.</li>
<li>Activate the plugin, open a page of the site while logged in and press <strong>✎ Modifica contenuti</strong>.</li>
</ol>
<p><strong>Requires:</strong> Orub Starter Theme, and Orub Blocks to edit the blocks.</p>
<p><strong>Updates:</strong> they come from GitHub like for a normal plugin, with the notice in <em>Dashboard → Updates</em>.</p>',
		'faq'          => '<h4>The "Modifica contenuti" button does not show up.</h4>
<p>It appears only to users who can edit the page, and only on tablets and computers. With LiteSpeed Cache, exclude <code>starter-live</code> from Minify, Combine and Delay JS.</p>
<h4>Do visitors see anything?</h4>
<p>No. Users who cannot edit receive neither the button nor the plugin\'s code.</p>
<h4>Can cached pages break?</h4>
<p>No. For users who can edit, the page is never cached; visitors see the normal version.</p>
<h4>Can I undo a saved change?</h4>
<p>For blocks and page texts yes, from the revisions in the admin, as for changes made in the editor. Record fields (price, surface…) have no revisions.</p>',
		'changelog'    => '<h4>0.2.8</h4><ul><li>Editing bar and messages in English when WordPress is not in Italian.</li></ul><h4>0.2.7</h4><ul><li>Backslashes (\\) in texts are no longer lost when saving.</li></ul>
<h4>0.2.6</h4><ul><li>Complete details window, in Italian and English: description, installation, FAQ and changes.</li></ul>
<h4>0.2.5</h4><ul><li>New name Orub Live, with icon and banner.</li></ul>
<h4>0.2.4</h4><ul><li>"Check again" finds the new version right away.</li></ul>
<h4>0.2.3</h4><ul><li>Icons in blocks; the same text in several places is updated together.</li></ul>
<h4>0.2.2</h4><ul><li>Updates also reach live sites installed with git.</li></ul>
<h4>0.2.1</h4><ul><li>Icon in links and buttons.</li></ul>
<h4>0.2.0</h4><ul><li>Updates from GitHub.</li></ul>
<h4>0.1.0</h4><ul><li>First version.</li></ul>',
	),
);
