<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{
    #[Route('/hi')]
    public function hello(){

        $classroom = "3A30";
        return $this->render("student/bonjour.html.twig",["classroom" => $classroom]);
    }

    #[Route('/test/{name}')]
    public function test($name){
        return $this->render("student/test.html.twig",["name" => $name]);
    }
}
