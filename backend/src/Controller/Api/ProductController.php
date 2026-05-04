<?php

namespace App\Controller\Api;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProductController extends AbstractController
{
    #[Route('/api/products', name: 'get_products', methods: ['GET'])]
    public function getAllProducts(EntityManagerInterface $manager): JsonResponse
    {
        $product = $manager->getRepository(Product::class)->findAll();
        $productsArray = [];

        foreach ($product as $p) {
            $productsArray[] = [
                'id' => $p->getId(),
                'name' => $p->getName(),
                'price' => $p->getPrice(),
                'stock' => $p->getStock(),
            ];
        }

        return new JsonResponse($productsArray);
    }

    #[Route('/api/admin/products', name: 'add_product', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function addProduct(EntityManagerInterface $manager, Request $request): JsonResponse
    {   
        $data = json_decode($request->getContent(), true);
        if (empty($data['name']) || empty($data['price']) || empty($data['stock']) || empty($data['category_id'])) {
            return new JsonResponse(['error' => 'name, price, stock and category_id are required'], 400);
        }
        
        $product = new Product();
        $product->setName($data['name']);
        $product->setImage($data['image']);
        $product->setDescription($data['description']);
        $product->setPrice($data['price']);
        $product->setStock($data['stock']);
        // Tu cherches l'objet Category par son id
        $category = $manager->getRepository(Category::class)->find($data['category_id']);
        if (!$category) {
            return new JsonResponse(['error' => 'Category not found'], 404);
        }
        // Puis tu passes l'objet complet
        $product->setCategory($category);
        $manager->persist($product);
        $manager->flush();
        return new JsonResponse([
            'message' => 'product has been created',
            'product' => [
                'id' => $product->getId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'price' => $product->getPrice(),
                'stock' => $product->getStock(),
                'image' => $product->getImage(),
                'category' => $product->getCategory()->getName(),
            ]
        ], 201);
        }
}
