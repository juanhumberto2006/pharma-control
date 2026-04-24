<?php 
// app/Http/Controllers/DocumentController.php
namespace App\Http\Controllers;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Paragraph;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function descargarDocumentacion()
    {
        $phpWord = new PhpWord();
        
        // Estilos base
        $phpWord->addTitleStyle(1, 
            ['size' => 16, 'bold' => true, 'color' => '0F2B46'],
            ['spaceAfter' => 120, 'borderBottomSize' => 3, 'borderBottomColor' => '0F2B46']
        );
        $phpWord->addTitleStyle(2,
            ['size' => 13, 'bold' => true, 'color' => '0F2B46'],
            ['spaceAfter' => 80, 'borderBottomSize' => 2, 'borderBottomColor' => '2563EB']
        );
        
        // Portada
        $section = $phpWord->addSection();
        $section->addTextBreak(8);
        
        $textrun = $section->addTextRun(['alignment' => 'center']);
        $textrun->addText('PHARMA CONTROL', ['size' => 24, 'bold' => true, 'color' => '0F2B46']);
        
        $section->addTextBreak(2);
        $textrun = $section->addTextRun(['alignment' => 'center']);
        $textrun->addText('Sistema ERP/POS para Farmacias y Droguerías', ['size' => 12, 'color' => '666666']);
        
        $section->addTextBreak(3);
        $textrun = $section->addTextRun(['alignment' => 'center']);
        $textrun->addText('Documentación Técnica y Funcional Completa', ['size' => 11, 'color' => '666666']);
        
        $section->addTextBreak(4);
        $textrun = $section->addTextRun(['alignment' => 'center']);
        $textrun->addText('Versión 2.0 — ' . now()->locale('es_CO')->isoFormat('LL'), ['size' => 10, 'color' => '666666']);
        
        // Tabla de información
        $table = $section->addTable(['width' => 5000, 'alignment' => 'center']);
        $info = [
            ['Empresa:', 'DevCol'],
            ['Ubicación:', 'Villanueva, Bolívar'],
            ['Fecha:', now()->locale('es_CO')->isoFormat('LL')],
            ['Estado:', 'En Desarrollo'],
            ['Clasificación:', 'Interno — Confidencial']
        ];
        
        foreach ($info as $row) {
            $table->addRow();
            $table->addCell(2000)->addText($row[0], ['bold' => true]);
            $table->addCell(3000)->addText($row[1]);
        }
        
        $section->addPageBreak();
        
        // Aquí agregarías el contenido dinámico desde tu vista o base de datos
        // Ejemplo para una sección:
        $section->addTitle('1. INTRODUCCIÓN', 1);
        $section->addText('Pharma Control es un sistema ERP/POS especializado para la gestión integral de farmacias...', 
            ['size' => 10, 'lineHeight' => 1.15]);
        
        // ... Continúa agregando todo el contenido ...
        
        // Guardar y descargar
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $filename = 'PharmaControl_Documentacion_v2.0_' . now()->format('Y-m-d') . '.docx';
        
        return response()->stream(function() use ($objWriter) {
            $objWriter->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
