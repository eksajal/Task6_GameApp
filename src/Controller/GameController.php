<?php
namespace App\Controller;

use App\Entity\Game;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response, JsonResponse};
use Symfony\Component\Routing\Attribute\Route;

class GameController extends AbstractController 
{
    #[Route('/', name: 'lobby')]
    public function lobby(GameRepository $repo): Response 
    {
        return $this->render('game/lobby.html.twig', [
            'games' => $repo->findBy(['status' => 'waiting'])
        ]);
    }

    #[Route('/create', name: 'create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response 
    {
        $name = $request->request->get('name', 'Anonymous');
        $game = (new Game())->setPlayerX($name)->setBoard(array_fill(0, 9, null))->setTurn('X')->setStatus('waiting');
        $em->persist($game);
        $em->flush();
        return $this->redirectToRoute('play', ['id' => $game->getId(), 'user' => $name]);
    }

    #[Route('/join/{id}', name: 'join')]
    public function join(Game $game, Request $request, EntityManagerInterface $em): Response 
    {
        $name = $request->query->get('name');
        // Prevent joining if game is full or if you are already player X
        if (!$game->getPlayerO() && $game->getPlayerX() !== $name && $name) {
            $game->setPlayerO($name)->setStatus('playing');
            $em->flush();
        }
        return $this->redirectToRoute('play', ['id' => $game->getId(), 'user' => $name]);
    }

    /**
     * EXIT LOGIC:
     * If Player X leaves -> Delete game.
     * If Player O leaves -> Set slot to null and status to waiting.
     */
    #[Route('/exit/{id}', name: 'exit')]
    public function exit(Game $game, Request $request, EntityManagerInterface $em): Response 
    {
        $user = $request->query->get('user');

        if ($user === $game->getPlayerX()) {
            $em->remove($game); // Host left, kill the room
        } elseif ($user === $game->getPlayerO()) {
            $game->setPlayerO(null)->setStatus('waiting')->setBoard(array_fill(0, 9, null)); // Guest left, reset room
        }

        $em->flush();
        return $this->redirectToRoute('lobby');
    }

    #[Route('/play/{id}', name: 'play')]
    public function play(Game $game, Request $request): Response 
    {
        return $this->render('game/play.html.twig', [
            'game' => $game, 
            'user' => $request->query->get('user'),
            'symbol' => ($request->query->get('user') === $game->getPlayerX()) ? 'X' : 'O'
        ]);
    }

    #[Route('/move/{id}', name: 'move', methods: ['POST'])]
    public function move(Game $game, Request $request, EntityManagerInterface $em): JsonResponse 
    {
        $data = json_decode($request->getContent(), true);
        $board = $game->getBoard();
        $symbol = $data['symbol'] ?? '';
        $index = $data['index'] ?? null;

        if ($game->getStatus() === 'playing' && $game->getTurn() === $symbol && $board[$index] === null) {
            $board[$index] = $symbol;
            $winPatterns = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
            $hasWinner = false;
            foreach ($winPatterns as $p) {
                if ($board[$p[0]] === $symbol && $board[$p[1]] === $symbol && $board[$p[2]] === $symbol) {
                    $game->setStatus('finished');
                    $hasWinner = true;
                    break;
                }
            }
            if (!$hasWinner && !in_array(null, $board)) $game->setStatus('draw');
            $game->setBoard($board);
            if ($game->getStatus() === 'playing') $game->setTurn($symbol === 'X' ? 'O' : 'X');
            $em->flush();
        }
        return new JsonResponse(['success' => true]);
    }

    #[Route('/rematch/{id}', name: 'rematch', methods: ['POST'])]
    public function rematch(Game $game, EntityManagerInterface $em): JsonResponse 
    {
        $game->setBoard(array_fill(0, 9, null))->setStatus('playing')->setTurn('X');
        $em->flush();
        return new JsonResponse(['success' => true]);
    }

    #[Route('/update/{id}', name: 'update', methods: ['GET'])]
    public function update(Game $game): JsonResponse 
    {
        $winnerName = null;
        if ($game->getStatus() === 'finished') {
            $winnerName = ($game->getTurn() === 'X') ? $game->getPlayerX() : $game->getPlayerO();
        }
        return new JsonResponse([
            'board' => $game->getBoard(),
            'turn' => $game->getTurn(),
            'status' => $game->getStatus(),
            'playerX' => $game->getPlayerX(),
            'playerO' => $game->getPlayerO(),
            'winner' => $winnerName
        ]);
    }
}