<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$sviProizvodi = [];



//Dobavljac1.xml
echo "\nUcitavam Dobavljac1.xml...";

$xml1 = simplexml_load_file('Dobavljaci/Dobavljac1.xml');

if ($xml1 === false) {
    echo "GRESKA: Ne mogu da ucitam Dobavljac1.xml\n";
} else {
    $brojac = 0;
    foreach ($xml1->product as $p) {
        $proizvod = [
            'supplier'   => (string) $p->acSupplier,
            'kategorija' => (string) $p->acSubCategory,
            'brend'      => (string) $p->acDept,
            'tezina'     => (string) $p->anDimWeightBrutto,
            'slika'      => '',
            'naziv'      => (string) $p->acName,
            'ean'        => (string) $p->acEan,
            'sku'        => (string) $p->acProduct,
            'opis'       => (string) $p->acProductDescription,
            'lager'      => (string) $p->anStock,
            'url'        => (string) $p->acSeoUrl,
            'cena'       => (string) $p->anPrice
        ];
        
        $sviProizvodi[] = $proizvod;
        $brojac++;
    }
    echo "  Ucitano: $brojac proizvoda\n\n";
}




//Dobavljac2.xml
echo "Ucitavam Dobavljac2.xml...";

$xml2 = simplexml_load_file('Dobavljaci/Dobavljac2.xml');

if ($xml2 === false) {
    echo "GRESKA: Ne mogu da ucitam Dobavljac2.xml\n";
} else {
    $brojac = 0;
    foreach ($xml2->artikal as $a) {

        $opis = (string) $a->opis;
        $opis = html_entity_decode($opis, ENT_QUOTES, 'UTF-8');
        $opis = strip_tags($opis);
        
        $proizvod = [
            'supplier'   => (string) $a->proizvodjac,
            'kategorija' => (string) $a->grupa,
            'brend'      => (string) $a->proizvodjac,
            'tezina'     => (string) $a->tezina_pakovanja,
            'slika'      => (string) $a->slika,
            'naziv'      => (string) $a->naziv,
            'ean'        => (string) $a->barkod,
            'sku'        => (string) $a->sifra,
            'opis'       => trim($opis),
            'lager'      => (string) $a->kolicina,
            'url'        => '',
            'cena'       => (string) $a->cena
        ];
        
        $sviProizvodi[] = $proizvod;
        $brojac++;
    }
    echo "  Ucitano: $brojac proizvoda\n\n";
}




//Dobavljac3.xml
echo "Ucitavam Dobavljac3.xml...";

$xml3 = simplexml_load_file('Dobavljaci/Dobavljac3.xml');

if ($xml3 === false) {
    echo "GRESKA: Ne mogu da ucitam Dobavljac3.xml\n";
} else {
    $brojac = 0;
    foreach ($xml3->artikal as $a) {

        $opis = (string) $a->opis;
        $opis = html_entity_decode($opis, ENT_QUOTES, 'UTF-8');
        $opisCist = strip_tags($opis);
        
        // Tezina je u HTML opisu, nije u XML tagu pa mora da se izvuce na ovaj nacin
        $tezina = '';
        if (preg_match('/Te[zž]ina[:\s]*([0-9.,]+\s*[gkGK]+)/iu', $opisCist, $matches)) {
            $tezina = trim($matches[1]);
        }
        
        $proizvod = [
            'supplier'   => (string) $a->proizvodjac,
            'kategorija' => (string) $a->grupa,
            'brend'      => (string) $a->proizvodjac,
            'tezina'     => $tezina,
            'slika'      => (string) $a->slika,
            'naziv'      => (string) $a->naziv,
            'ean'        => (string) $a->barkod,
            'sku'        => (string) $a->sifra,
            'opis'       => trim($opis),
            'lager'      => (string) $a->kolicina,
            'url'        => '',
            'cena'       => (string) $a->mpcena
        ];
        
        $sviProizvodi[] = $proizvod;
        $brojac++;
    }
    echo "  Ucitano: $brojac proizvoda\n\n";
}

echo "Ukupno proizvoda: " . count($sviProizvodi) . "\n";



//Sortiranje proizvoda
echo "\nSortiranje proizvoda po supplier-u abecedno...\n\n";

usort($sviProizvodi, function($a, $b) {
    return strcasecmp($a['supplier'], $b['supplier']);
});



//Kreiranje kombinovani.xml
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

$root = $dom->createElement('sviProizvodi');
$dom->appendChild($root);

foreach ($sviProizvodi as $p) {
    
    $proizvod = $dom->createElement('proizvod');
    
    $proizvod->appendChild($dom->createElement('supplier', $p['supplier']));
    $proizvod->appendChild($dom->createElement('kategorija', $p['kategorija']));
    $proizvod->appendChild($dom->createElement('brend', $p['brend']));
    $proizvod->appendChild($dom->createElement('tezina', $p['tezina']));
    $proizvod->appendChild($dom->createElement('slika', $p['slika']));
    $proizvod->appendChild($dom->createElement('naziv', $p['naziv']));
    $proizvod->appendChild($dom->createElement('ean', $p['ean']));
    $proizvod->appendChild($dom->createElement('sku', $p['sku']));
    $proizvod->appendChild($dom->createElement('opis', $p['opis']));
    $proizvod->appendChild($dom->createElement('lager', $p['lager']));
    $proizvod->appendChild($dom->createElement('url', $p['url']));
    $proizvod->appendChild($dom->createElement('cena', $p['cena']));
    
    $root->appendChild($proizvod);
}

$dom->save('kombinovani.xml');

echo "Kombinovani fajl je kreiran i sačuvan: kombinovani.xml\n";
echo "\nLazar Birtašević\n\n";
