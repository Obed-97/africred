{{-- Cellules T-1 / T / Variation d'un indicateur du rapport trimestriel.
     $v = ['t1' => ..., 't' => ..., 'variation' => float|null]  ;  $montant = true pour un montant en FCFA --}}
@php
    $estMontant = !empty($montant);
    $formatValeur = fn ($x) => $estMontant ? number_format($x, 0, ',', ' ') . ' CFA' : $x;
    $variation = $v['variation'];
    $texteVariation = $variation === null
        ? '—'
        : (($variation > 0 ? '+' : '') . number_format($variation, 2, ',', ' ') . ' %');
    $couleur = $variation === null || $variation == 0 ? '#696969' : ($variation > 0 ? '#1f8b4c' : '#c0392b');
@endphp
<td colspan="1" class="text-center"><input class="input" type="text" size="{{ $estMontant ? 12 : 5 }}" value="{{ $formatValeur($v['t1']) }}" style="text-align:center; color:#696969;" readonly></td>
<td colspan="1" class="text-center"><input class="input" type="text" size="{{ $estMontant ? 12 : 5 }}" value="{{ $formatValeur($v['t']) }}" style="text-align:center; color:#696969;" readonly></td>
<td colspan="1" class="text-center"><input class="input" type="text" size="7" value="{{ $texteVariation }}" title="{{ $variation === null ? 'Non calculable : valeur nulle au trimestre précédent' : 'Variation = (T - (T-1)) / (T-1) x 100' }}" style="text-align:center; color:{{ $couleur }};" readonly></td>
