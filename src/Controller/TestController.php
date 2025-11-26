<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class TestController extends AbstractController
{
    #[Route('/test', name: 'test')]
    public function index(TranslatorInterface $translator): Response
    {
        $translated = $translator->trans('A message from the test file.');

        return new Response(
            '<html><body>' . $translated . '</body></html>'
        );
    }
}
