<?php
namespace App\Services;

use App\Models\Sale;

class ReceiptPdfService
{
    public function render(Sale $sale): string
    {
        $lines=['NEXO ERP - COMPROBANTE INTERNO','Número: '.$sale->number,'Fecha: '.$sale->sold_at?->format('Y-m-d H:i'),'Método: '.$sale->payment_method,''];
        foreach($sale->items as $item) $lines[]=$item->quantity.' x '.$item->unit_price.'  Producto #'.$item->product_id.'  '.$item->line_total;
        $lines[]=''; $lines[]='Subtotal: '.$sale->subtotal; $lines[]='Impuestos: '.$sale->tax; $lines[]='Descuento: '.$sale->discount; $lines[]='TOTAL: '.$sale->total; $lines[]='Comprobante interno: no es factura electrónica DIAN.';
        $content="BT\n/F1 11 Tf\n50 780 Td\n"; foreach($lines as $line){$content.='('.$this->escape($line).") Tj\n0 -18 Td\n";} $content.="ET\n";
        $objects=[]; $objects[]='<< /Type /Catalog /Pages 2 0 R >>'; $objects[]='<< /Type /Pages /Kids [3 0 R] /Count 1 >>'; $objects[]='<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>'; $objects[]='<< /Length '.strlen($content).' >>\nstream\n'.$content.'endstream'; $objects[]='<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $pdf="%PDF-1.4\n"; $offsets=[]; foreach($objects as $index=>$object){$offsets[$index+1]=strlen($pdf);$pdf.=($index+1).' 0 obj\n'.$object."\nendobj\n";} $xref=strlen($pdf); $pdf.="xref\n0 ".(count($objects)+1)."\n0000000000 65535 f \n"; foreach($offsets as $offset)$pdf.=str_pad((string)$offset,10,'0',STR_PAD_LEFT)." 00000 n \n"; $pdf.="trailer\n<< /Size ".(count($objects)+1)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF"; return $pdf;
    }
    private function escape(string $value): string { return str_replace(['\\','(',')'],['\\\\','\\(','\\)'],iconv('UTF-8','Windows-1252//TRANSLIT',$value) ?: $value); }
}
