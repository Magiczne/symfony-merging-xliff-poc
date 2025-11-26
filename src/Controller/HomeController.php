<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Translation\TranslatorBagInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class HomeController extends AbstractController
{
    public function __construct(
        private readonly TranslatorInterface $translator,
        #[Autowire(service: 'translator.default')]
        private readonly TranslatorBagInterface $translatorBag,
        #[AutowireIterator('translation.loader')]
        private readonly iterable $loaders
    ) {
    }

    #[Route(path: '/', name: 'home')]
    public function home()
    {
//        dd($this->translator, $this->translatorBag);

        return $this->render('home.html.twig');
    }
}