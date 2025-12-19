<?php

namespace App\Controller;
use App\Repository\PlayersRepository;
use App\Repository\ItemsRepository;
use App\Repository\InventoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GameController extends AbstractController
{
    #[Route('/game/players', name: 'app_game')]
    public function playersView(PlayersRepository $playersRepository): Response
    {
        $players = $playersRepository->createQueryBuilder('p')
        ->select('
         p.id as playerId ,
         p.nickname as playerName ,
         p.level as playerLevel')
        ->getQuery()
        ->getResult();
        return $this->render('game/players.html.twig', [
            'players' => $players,
        ]);
    }
    #[Route('/game/items', name: 'app_game')]
    public function itemsView(ItemsRepository $itemsRepository): Response
    {
        $items = $itemsRepository->createQueryBuilder('it')
        ->select('
         it.id as itemId ,
         it.name as itemName ,
         it.rariti as itemRarity ,
         it.price as itemPrice
          ')
        ->getQuery()
        ->getResult();
        return $this->render('game/items.html.twig', [
            'items' => $items,
        ]);
    }
    #[Route('/game/inventory', name: 'app_game')]
    public function inventoryView(InventoryRepository $inventoryRepository): Response
    {
        $inventoryes = $inventoryRepository->createQueryBuilder('in')
        ->select('
         p.nickname as playerName ,
         it.name as itemName ,
         it.rariti as itemRarity ,
         it.price as itemPrice
          ')
        ->join('in.player' , 'p')
        ->join('in.item' , 'it')
        ->getQuery()
        ->getResult();
        return $this->render('game/inventoryes.html.twig', [
            'inventoryes' => $inventoryes,
        ]);
    }
}
