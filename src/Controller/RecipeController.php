<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecipeRepository;
use App\Enum\Difficulty;

final class RecipeController extends AbstractController
{
    #[Route('/recipes', name: 'app_recipe')]
    public function index(RecipeRepository $recipeRepository): Response
    {
        $recipes = $recipeRepository->findAll();
        
        usort($recipes, fn($a, $b) => $a->getDuration() <=> $b->getDuration());
        
        $total = count($recipes);

        return $this->render('recipe/index.html.twig', [
            'controller_name' => 'RecipeController',
            'recipes' => $recipes,
            'total' => $total
        ]);
    }

    #[Route('/recipes/author/{author}', name: 'app_recipe_author')]
    public function author(RecipeRepository $recipeRepository, string $author): Response
    {
        $recipes = $recipeRepository->findBy(['author' => $author]);

        return $this->render('recipe/author.html.twig', [
            'author' => $author,
            'recipes' => $recipes
        ]);
    }

    #[Route('/recipes/duration/{order}', name: 'app_recipe_duration')]
    public function duration(RecipeRepository $recipeRepository, string $order): Response
    {
        $recipes = $recipeRepository->findAll();
        
        if ($order === 'asc') {
            usort($recipes, fn($a, $b) => $a->getDuration() <=> $b->getDuration());
        } elseif ($order === 'desc') {
            usort($recipes, fn($a, $b) => $b->getDuration() <=> $a->getDuration());
        }

        return $this->render('recipe/duration.html.twig', [
            'controller_name' => 'RecipeController',
            'recipes' => $recipes,
            'order' => $order
        ]);
    }

    #[Route('/recipes/difficulty/{difficulte}', name: 'app_recipe_difficulty')]
    public function difficulty(RecipeRepository $recipeRepository, string $difficulte): Response
    {
        $difficulty = Difficulty::tryFrom($difficulte);
        
        $recipes = [];
        if ($difficulty !== null) {
            $all = $recipeRepository->findAll();
            $recipes = array_filter($all, fn($r) => $r->getDifficulty() === $difficulty);
        }

        return $this->render('recipe/difficulty.html.twig', [
            'controller_name' => 'RecipeController',
            'recipes' => $recipes,
            'difficulte' => $difficulte,
            'difficulty' => $difficulty
        ]);
    }

    #[Route('/recipes/{id}', name: 'app_recipe_detail')]
    public function detail(RecipeRepository $recipeRepository, int $id): Response
    {
        $recipe = $recipeRepository->find($id);

        if (!$recipe) {
            throw $this->createNotFoundException('Recette non trouvée');
        }

        return $this->render('recipe/detail.html.twig', [
            'controller_name' => 'RecipeController',
            'recipe' => $recipe
        ]);
    }

}
