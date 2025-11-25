<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use App\Service\UploaderHelper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/admin/view/product', name: 'app_product')]
    public function index(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findAll();

        return $this->render('admin/product/index.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/admin/add/product', name: 'app_add_product')]
    public function new(Request $request, EntityManagerInterface $entityManager, UploaderHelper $uploaderHelper): Response
    {
        $product = new Product();

        $form = $this->createForm(ProductType::class, $product);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            $product->setCreatedAt(new \DateTimeImmutable());

            $uploadedFile = $form['image']->getData();

            if($uploadedFile){
                $newFilename = $uploaderHelper->uploadProductImage($uploadedFile); 
                $product->setImage($newFilename);
            }

            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'Product successfully created!');

            return $this->redirectToRoute('app_product');
        }

        return $this->render('admin/product/new.html.twig', [
            'form' => $form->createView(),
            'isEdit' => false,
        ]);

    }

    #[Route('/admin/product/{id}', name: 'app_show_product')]
    public function show(Product $product)
    {
        return $this->render('admin/product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/admin/product/edit/{id}', name: 'app_edit_product')]
    public function edit(EntityManagerInterface $em, Request $request, Product $product, UploaderHelper $uploaderHelper): Response
    {
        $originalImage = $product->getImage();

        $form = $this->createForm(ProductType::class, $product);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){

            $newImage = $form['image']->getData();

            if($newImage) {

                if($originalImage) {
                    $uploaderHelper->deleteProductImage($originalImage);
                }

                $newImage = $uploaderHelper->uploadProductImage($newImage);
                $product->setImage($newImage);
            }

            $em->flush();
            $this->addFlash('success', 'Successfully updated!');

            return $this->redirectToRoute('app_product');

        }

        return $this->render('admin/product/new.html.twig', [
            'form' => $form,
            'isEdit' => true,
        ]);

    }

    #[Route('/admin/product/delete/{id}', name: 'app_delete_product', methods:['POST'])]
    public function delete(EntityManagerInterface $em, Product $product, UploaderHelper $uploaderHelper): Response
    {
        $image = $product->getImage();

        if($image) {
            $uploaderHelper->deleteProductImage($image);
        }

        $em->remove($product);
        $em->flush();

        $this->addFlash('success', 'Successfully deleted!');

        return $this->redirectToRoute('app_product');
    }
}
