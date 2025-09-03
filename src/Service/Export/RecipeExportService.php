<?php

declare(strict_types=1);


namespace App\Service\Export;

use App\Entity\Recipe;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class RecipeExportService
{
    private Environment $twig;
    private KernelInterface $kernel;

    public function __construct(
        Environment $twig,
        KernelInterface $kernel
    )
    {
        $this->twig = $twig;
        $this->kernel = $kernel;
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function export(Recipe $recipe): Response
    {
        $imagePath = null;
        if ($recipe->getPathImage()){
            $imagePath = $this->kernel->getProjectDir() . '/public/uploads/' . $recipe->getPathImage();
        }


        $html = $this->twig->render('pdf/export_recipe.html.twig', [
            'recipe' => $recipe,
            'imagePath' => $imagePath
        ]);

        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($pdfOptions);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();
        $pdfOutput = $dompdf->output();

        return new Response($pdfOutput, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $recipe->getTitle() . '.pdf"',
        ]);
    }
}