<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Controller\Controller;
use Cake\Http\Response;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Turns a CakePHP template into a downloadable PDF (uses dompdf).
 *
 * Usage inside any controller action:
 *
 *   return (new PdfExporter())->download($this, 'Admin/Users/pdf', ['users' => $users], 'users-list.pdf');
 *
 * The template is rendered with layout templates/layout/pdf.php.
 * Teammates can reuse this for their own PDF exports (e.g. evaluation results).
 */
class PdfExporter
{
    /**
     * @param \Cake\Controller\Controller $controller Current controller
     * @param string $template Template path relative to templates/, without .php
     * @param array<string, mixed> $viewVars Variables for the template
     * @param string $filename Download file name
     * @param string $orientation portrait|landscape
     * @return \Cake\Http\Response
     */
    public function download(
        Controller $controller,
        string $template,
        array $viewVars,
        string $filename,
        string $orientation = 'portrait',
    ): Response {
        $builder = clone $controller->viewBuilder();
        $builder
            ->setLayout('pdf')
            ->setTemplatePath(dirname($template))
            ->setTemplate(basename($template));
        $builder->setVars($viewVars + ['title' => pathinfo($filename, PATHINFO_FILENAME)]);
        $html = $builder->build($controller->getRequest())->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false); // never fetch outside files
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', $orientation);
        $dompdf->render();

        return $controller->getResponse()
            ->withType('pdf')
            ->withDownload($filename)
            ->withStringBody((string)$dompdf->output());
    }
}
