<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Description of FormationsControllerTest
 *
 * @author Shayn
 */
class FormationsControllerTest extends WebTestCase{

    public function testAccespage() {
        $client = static::createClient();
        $client->request('GET', '/formations');
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }
    
    public function testContenuPage(){
        $client = static::createClient();
        $crawler = $client->request('GET', '/formations');
        $this->assertSelectorTextContains('th', 'formation');
        $this->assertCount(5, $crawler->filter('th'));
        $this->assertSelectorTextContains('h5', 'Eclipse n°8 : Déploiement');        
    }  
    
    public function testLinkFormation(){
        $client = static::createClient();
        $client->request('GET', '/formations');
        // clic sur le lien (le nom d'une formation)
        $client->clickLink('Miniature vidéo de formation');
        // récupération du résultat du clic
        $response = $client->getResponse();
        //dd($client->getRequest());
        // contrôle si le client existe
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        // récupération de la route et contrôle qu'elle est correcte
        $uri = $client->getRequest()->server->get('REQUEST_URI');
        $this->assertEquals('/formations/formation/1', $uri);
        // vérifie le contenu de la page
        $this->assertSelectorTextContains('h4', 'Eclipse n°8 : Déploiement');
    }    
    
    public function testFiltreFormation(){
        $client = static::createClient();
        $client->request('GET', '/formations');
        // simulation de la soumission du formaulaire
        $crawler = $client->submitForm('filtrer', [
            'recherche' => 'Eclipse n°8 : Déploiement'
        ]);
        // vérifie le nombre de lignes obtenues
        $this->assertCount(1, $crawler->filter('h5'));
        // vérifie si la formation correspond à la recherche
        $this->assertSelectorTextContains('h5', 'Eclipse n°8 : Déploiement');
    }
    
    public function testTriFormation(){
        $client = static::createClient();
        $client->request('GET', '/formations');
        // clic sur le lien de tri décroissant
        $client->clickLink('>');
        // vérifie si la formation correspond à la recherche
        $this->assertSelectorTextContains('h5', 'UML : Diagramme de paquetages');
    }
}
