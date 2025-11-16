<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController extends AbstractController
{
    #[Route('admin/category', name: 'app_category')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();

        return $this->render('admin/category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('admin/add/category', name: 'app_add_category')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $category = new Category();
        
        $form = $this->createForm(CategoryType::class, $category);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($category);
            $entityManager->flush();

            $this->addFlash('success', 'Category successfully created!');

            return $this->redirectToRoute('app_category');
        }

        return $this->render('admin/category/new.html.twig', [
            'form' => $form->createView(),
            'isEdit' => false,
        ]);
    }

    #[Route('admin/category/{id}', name: 'app_show_category')]
    public function show(Category $category): Response
    {
        return $this->render('admin/category/show.html.twig', [
            'category' => $category,
        ]);
    }

    #[Route('admin/category/edit/{id}', name: 'app_edit_category')]
    public function edit(EntityManagerInterface $em, Request $request, Category $category): Response
    {
        $form = $this->createForm(CategoryType::class, $category);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            
            $em->flush();

            $this->addFlash('success', 'Category Successfully Updated!');

            return $this->redirectToRoute('app_category');
        }

        return $this->render('admin/category/new.html.twig', [
            'form' => $form->createView(),
            'isEdit' => true,

        ]);

    }  

    #[Route('admin/category/delete/{id}', name: 'app_delete_category', methods:['POST'])]
    public function delete(EntityManagerInterface $em, Category $category)
    {
        $em->remove($category);
        $em->flush();

        $this->addFlash('success', 'Category Successfully Deleted!');

        return $this->redirectToRoute('app_category');
    }
}
