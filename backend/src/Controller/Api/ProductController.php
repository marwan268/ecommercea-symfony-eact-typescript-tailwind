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
    #[Route('/api/products', name: 'get_all_products', methods: ['GET'])]
    public function getAllProducts(EntityManagerInterface $manager): JsonResponse
    {
        $product = $manager->getRepository(Product::class)->findAll();
        $productsArray = [];

        foreach ($product as $p) {
            $productsArray[] = [
                'id' => $p->getId(),
                'name' => $p->getName(),
                'description' => $p->getDescription(),
                'category' => $p->getCategory()->getName(),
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

        #[Route('/api/products/{id}', name: 'get_product', methods: ['GET'])]
        public function getProduct(EntityManagerInterface $manager,int $id): JsonResponse
        {
            $product = $manager->getRepository(Product::class)->find($id);
            if(!$product){
                return new JsonResponse(['error' => 'Product with id: '.$id.' not found'], 404);
            }
            return new JsonResponse([
                'message' => 'product with id : '.$product->getId(),
                'product' => [
                    'name' => $product->getName(),
                    'description' => $product->getDescription(),
                    'price' => $product->getPrice(),
                    'stock' => $product->getStock(),
                    'image' => $product->getImage(),
                    'category' => $product->getCategory()->getName(),
                    ]
                ], 200);
        }

        #[Route('/api/admin/products/{id}', name: 'delete_product', methods: ['DELETE'])]
        #[IsGranted('ROLE_ADMIN')]
        public function deleteProduct(EntityManagerInterface $manager,int $id): JsonResponse
        {
            $product = $manager->getRepository(Product::class)->find($id);
            if(!$product){
                return new JsonResponse(['error' => 'Product with id: '.$id.' not found'], 404);
            }
            $manager->remove($product);
            $manager->flush();
            return new JsonResponse([
                'message' => 'product with id : '.$id.' has been deleted'
                ], 200);
        }

        // #[Route('/api/admin/products/{id}', name: 'delete_product', methods: ['DELETE'])]
        // #[IsGranted('ROLE_ADMIN')]
        // public function deleteProduct(EntityManagerInterface $manager,Product $product): JsonResponse
        // {
        //     $manager->remove($product);
        //     $manager->flush();
        //     return new JsonResponse([
        //         'message' => 'product with id : '.$product->getId().' has been deleted'
        //         ], 200);
        // }


        #[Route('/api/admin/product/{id}', name: 'edit_product', methods: ['PATCH'])]
        #[IsGranted('ROLE_ADMIN')]
        public function editProduct(EntityManagerInterface $manager, int $id, Request $request): JsonResponse
        {
            $product = $manager->getRepository(Product::class)->find($id);
            if (!$product) {
                return new JsonResponse(['error' => "Product with id $id not found"], 404);
            }

            $data = json_decode($request->getContent(), true);

            if (isset($data['name'])) {
                $product->setName($data['name']);
            }
            if (isset($data['image'])) {
                $product->setImage($data['image']);
            }
            if (isset($data['description'])) {
                $product->setDescription($data['description']);
            }
            if (isset($data['price'])) {
                $product->setPrice($data['price']);
            }
            if (isset($data['stock'])) {
                $product->setStock($data['stock']);
            }
            if (isset($data['category_id'])) {
                $category = $manager->getRepository(Category::class)->find($data['category_id']);
                if (!$category) {
                    return new JsonResponse(['error' => 'Category not found'], 404);
                }
                $product->setCategory($category);
            }

            $manager->flush();

            return new JsonResponse([
                'message' => 'Product '.$product->getId().' has been updated',
                'product' => [
                    'id' => $product->getId(),
                    'name' => $product->getName(),
                    'description' => $product->getDescription(),
                    'price' => $product->getPrice(),
                    'stock' => $product->getStock(),
                    'image' => $product->getImage(),
                    'category' => [
                        'id' => $product->getCategory()->getId(),
                        'name' => $product->getCategory()->getName()
                    ]
                ]
            ], 200);
        }
}
