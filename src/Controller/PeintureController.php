<?php
namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Peinture;
use App\Form\PeintureType;
use App\Repository\PeintureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CommentaireRepository;



#[Route('/peinture')]
class PeintureController extends AbstractController
{
    // #[Route('/', name: 'peinture_new', methods: ['GET'])]
    public function index(PeintureRepository $peintureRepository): Response
    {
        return $this->render('peinture/index.html.twig', [
            'peintures' => $peintureRepository->findAll(),
        ]);
    }

     public function new(): Response
    {
        return $this->render('peinture/new.html.twig');
    }

    public function ajoute(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Request $request: Symfony kayjib l’objet Request li fih toutes les données li jayin men formulaire ou men URL.
        // EntityManagerInterface $entityManager: had objet kaykhllik tdir CRUD (Create, Read, Update, Delete) m3a la base de données en utilisant Doctrine.
        $peinture = new Peinture();
        // creeeation nouvel objet Peinture
        
        $peinture->setTitre($request->request->get('titre'));
        $peinture->setArtiste($request->request->get('artiste'));
        $peinture->setDimensions($request->request->get('dimensions'));
        $peinture->setTechnique($request->request->get('technique'));
        // $request->request->get('champ'): hna Symfony kayjib la valeur men le formulaire POST.
// Chaque champ (titre, artiste, dimensions, technique) kaymchi directement dans l’objet Peinture via les setters.
        // Convertir la date
        $date = new \DateTime($request->request->get('date'));
        $peinture->setDate($date);
        // $request->request->get('date') rah string (ex: "2026-01-03"), donc khassna ndir conversion.
        //$peinture->setDate($date): n7tio date f l’objet Peinture.

        $entityManager->persist($peinture);
        $entityManager->flush();

        $this->addFlash('success', 'La peinture a été ajoutée avec succès!');

        return $this->redirectToRoute('index');
    }

    public function modifier(int $id, PeintureRepository $peintureRepository)
    {
        $peinture =$peintureRepository->find($id);
        return $this->render('peinture/modifier.html.twig', compact('peinture'));
    }

     public function update(EntityManagerInterface $entityManager, Request $request)
    {
        $id = $request->request->get("id");
        $peintur = $entityManager->getRepository(Peinture::class)->find($id);
        $titre = $request->request->get("titre");
        $artiste = $request->request->get("artiste");
        $dimensions = $request->request->get("dimensions");
        $technique = $request->request->get("technique");
        $date = $request->request->get("date");

        $peintur->setTitre($titre);
        $peintur->setArtiste($artiste);
        $peintur->setDimensions($dimensions);
        $peintur->setTechnique($technique);
        $date = new \DateTime($date);
        $peintur->setDate($date);

        $entityManager->flush();
        return $this->redirect('/');
    }

     public function supprimer(int $id, EntityManagerInterface $entityManager)
    {
        $peinture = $entityManager->getRepository(Peinture::class)->find($id);
        $entityManager->remove($peinture);
        $entityManager->flush();
        return $this->redirect('/');
    }


    public function ajoutecommentaire(CommentaireRepository $commentaireRepository): Response
    {
        return $this->render('peinture/ajoutecommentaire.html.twig', [
            'commentaire' => $commentaireRepository->findAll(),
        ]);
    }


    
}