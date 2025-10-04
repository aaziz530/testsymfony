<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AuthorRepository;
Use App\Entity\Author;
use Doctrine\Persistence\ManagerRegistry;

final class AuthorController extends AbstractController
{
    public $authors = array(
        array('id' => 1 , 'picture' => '/images/Victor-Hugo.jpeg' , 'username' => 'Victor Hugo' , 'email' => 'victor.hugo@gmail.com' , 'nb_books' => 100),
        array('id' => 2 , 'picture' => '/images/william-shakespeare.jpeg' , 'username' => 'William Shakespeare' , 'email' => 'william.shakespeare@gmail.com' , 'nb_books' => 200),
        array('id' => 3 , 'picture' => '/images/Taha-Hussein.jpeg' , 'username' => 'Taha Hussein' , 'email' => 'taha.hussein@gmail.com' , 'nb_books' => 300),
    );


    #[Route('/author/{name}', name: 'app_author')]
    public function showAuthor(string $name): Response
    {
        return $this->render("author/show.html.twig",["name" => $name]);
    }


    #[Route('/list', name: 'app_author_list')]
    public function listAuthor(): Response{
        return $this->render("author/list.html.twig",["list" => $this->authors]);
    }


    #[Route('/details/{id}', name: 'app_author_details')]
    public function authorDetails(int $id, ManagerRegistry $manager, AuthorRepository $repo): Response{

        $em = $manager->getManager();
        $author = $repo->find($id);




        // $author = [];

        // foreach ($this->authors as $a) {
        //     if ($a['id'] == $id) {
        //         $author = $a;
        //     }
        // }


        return $this->render("author/detailsAuthor.html.twig",["id" => $id , "author" => $author]);
    }




    #[Route('/affiche', name: 'app_author_affiche')]
    public function listAuthorsFromDb(AuthorRepository $repo){


        $authors = $repo->findAll();

        return $this->render('author/affiche.html.twig', ["list" => $authors]);
    }


    #[Route('/add', name: 'app_author_add')]
    public function addAuthor(ManagerRegistry $manager){

        $em = $manager->getManager();

        $newAuthor = new Author();
        $newAuthor->setUsername("Mohamed");
        $newAuthor->setEmail("mohamed@esprit.tn");

        $em->persist($newAuthor);
        
        $em->flush();

        return $this->redirectToRoute("app_author_affiche");
    }


    #[Route('/delete/{id}', name: 'app_author_delete')]
    public function delete($id , ManagerRegistry $manager, AuthorRepository $repo){

        $em = $manager->getManager();
        $author = $repo->find($id);

        $em->remove($author);
        $em->flush();
        return $this->redirectToRoute("app_author_affiche");

    }
}
