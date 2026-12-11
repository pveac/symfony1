<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    /**
     * @var list<array{id: int, title: string, year: int, description: string}>
     */
    private array $movies = [
    [
        'id' => 1,
        'title' => 'Грязь',
        'year' => 2013,
        'description' => 'Главный герой — Брюс Робертсон, детектив-сержант сыскной полиции города ' .
            'Эдинбурга, стремящийся получить вакантную должность детектива-инспектора. Начальник Брюса Боб ' .
            'Тоал поручает ему руководство расследованием убийства японского студента в подземном переходе. ' .
            'Кроме Брюса на должность инспектора претендуют также его коллеги по отделу сыскной полиции. ' .
            'Робертсон использует все возможные средства, чтобы устранить соперников, подставляя и унижая их...',
    ],
    [
        'id' => 2,
        'title' => 'Бесславные ублюдки',
        'year' => 2009,
        'description' => 'Вторая мировая война. В оккупированной немцами Франции группа американских ' .
            'солдат-евреев наводит страх на нацистов, жестоко убивая и скальпируя солдат. ' .
            'Американский спецотряд жестоко расправляется с нацистами. Пародия на военные фильмы ' .
            'от Квентина Тарантино.',
    ],
    [
        'id' => 3,
        'title' => 'На игле',
        'year' => 1996,
        'description' => 'История четырёх друзей-наркоманов в Эдинбурге 1990-х годов. Кто-то из них ' .
            'пытается завязать, а кто-то озабочен только тем, как достать очередную дозу.',
    ],
    ];

    #[Route('/movies', name: 'movie_index')]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/random', name: 'movie_random', methods: ['GET'])]
    public function random(): Response
    {
        $random = array_rand($this->movies);
        $movie = $this->movies[$random];

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/movies/{id}', name: 'movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        $movie = $this->findMovieById($id);

        if ($movie === null) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    /**
     * @return array{id: int, title: string, year: int, description: string}|null
     */
    private function findMovieById(int $id): ?array
    {
        foreach ($this->movies as $movie) {
            if ($movie['id'] === $id) {
                return $movie;
            }
        }

        return null;
    }
}
