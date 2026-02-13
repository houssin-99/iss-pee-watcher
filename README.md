# 🚀 ISS Pee-Watcher Dashboard

Dit project is een live monitoring dashboard voor de urine-opslagtanks van het International Space Station (ISS). Gebouwd als een oefening in "vibe coding" en real-world engineering.

## 🏗️ Architectuur & Data Flow
Het dashboard gebruikt een gescheiden frontend en backend:
- **Frontend (HTML/CSS/JS):** Toont een Command Center interface (inclusief live NASA camera). Het haalt asynchroon data op via de Fetch API en update de interface elke 3 seconden (Polling).
- **Backend (PHP):** Werkt als een proxy/middleman. Het probeert als Web Crawler data van externe bronnen te halen via cURL. Omdat de echte NASA-telemetrie niet via een simpele API werkt, gebruikt de backend een robuust Fallback-systeem.

## 🧠 5 Ontdekte Concepten

Tijdens dit project heb ik de volgende concepten toegepast en onderzocht, precies zoals de realiteit me dwong te doen:

1. **API calls vs. WebSockets:** Ik ontdekte dat NASA géén simpele REST JSON API heeft voor de urinetank (NODE3000005). Ze gebruiken een real-time stroom via het Lightstreamer protocol (WebSockets). Omdat PHP ontworpen is voor korte *request-response* acties, kan het zo'n WebSocket niet efficiënt openhouden.
2. **Web Crawler & cURL:** Omdat we de WebSocket niet konden gebruiken, probeerde ik met een PHP cURL-script (een crawler) de HTML van een bestaande tracker-website te downloaden en het percentage eruit te 'scrapen'.
3. **Reliability Thinking (Fallback waarden):** De web crawler mislukte deels omdat moderne websites hun data via JavaScript inladen (client-side rendering); cURL ziet dan alleen lege HTML. Om te voorkomen dat de app crasht als externe netwerken falen, heb ik een fallback-mechanisme gebouwd dat automatisch realistische waarden genereert wanneer de scraping faalt.
4. **JSON Parser:** De PHP backend gebruikt `json_encode()` om server-arrays veilig te vertalen naar een universeel JSON-formaat dat de JavaScript frontend begrijpt.
5. **Polling (Asynchroon):** Omdat we WebSockets in PHP moesten laten vallen, gebruikt de frontend `setInterval()` met de Fetch API. Elke 3 seconden "pollt" (vraagt) het de server om nieuwe data zonder de pagina te herladen.

## 🤖 Vibe Coding Reflectie (De Illusie van Competentie)

*Welke delen schreef de AI die ik initieel vertrouwde, maar later ontdekte dat ze fout waren?*

1. **De `curl_close()` valstrik:** In het begin gaf de AI mij PHP-code met de functie `curl_close()`. Ik vertrouwde dit, maar de terminal gaf een warning: `Deprecated since 8.5`. Vroeger was dit nodig, maar moderne PHP-versies doen dit automatisch. Ik heb de functie verwijderd om de code schoon te houden.
2. **Levensgevaarlijke Testdata:** Om het 90%-alarm in de frontend te testen, had de AI de fallback-waarde ingesteld op een willekeurig getal tussen 70% en 96%. Dit werkte perfect voor UI-testing, maar ik besefte later dat dit domein-technisch onzin is. Als de ISS-tank continu op 90% draait, is de UPA (Urine Processor Assembly) overbelast en is er sprake van een noodsituatie. Ik heb dit gecorrigeerd naar realistische dagelijkse waarden (15% - 65%).
3. **De "API's zijn makkelijk" Illusie:** De AI stelde in het begin voor om "gewoon de NASA API" aan te roepen. De docent waarschuwde hier al voor: *documentation lies*. De officiële API is onbereikbaar voor simpele PHP requests. Dit forceerde mij om Web Crawling in te zetten en te focussen op *Reliability Thinking* (het vangnet).