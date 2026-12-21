<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shipping Label - {{ $fo->fulfilment_order_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #0f172a;
            margin: 0;
            padding: 8px;
        }
        .label-container {
            border: 2px solid #000;
            padding: 12px;
            max-width: 400px;
            margin: 0 auto;
        }
        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        .barcode {
            font-family: monospace;
            font-size: 20px;
            letter-spacing: 4px;
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
            border: 1px dashed #000;
            padding: 6px;
            background: #f8fafc;
        }
        .section {
            border-bottom: 1px solid #000;
            padding: 6px 0;
        }
    </style>
</head>
<body>

@php
    $officialLogoPath = public_path('images/onestall-logo.jpg');
    $labelLogoBase64 = file_exists($officialLogoPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($officialLogoPath)) : null;
@endphp

    <div class="label-container">
        <table width="100%" class="header">
            <tr>
                <td>
                    @if($labelLogoBase64)
                        <img src="{{ $labelLogoBase64 }}" alt="OneStall" style="height: 28px; width: auto; margin-bottom: 2px;">
                    @endif
                    <div style="font-size: 13px; font-weight: 900; letter-spacing: -0.5px;">{{ strtoupper(setting('name', 'OneStall')) }} LOGISTICS</div>
                    <div style="font-size: 9px; font-weight: bold;">PARCEL &amp; EXPRESS DISPATCH</div>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <div style="font-size: 10px; font-weight: bold; border: 1px solid #000; padding: 2px 6px; display: inline-block;">
                        @if($fo->fulfilment_type === \App\Enums\FulfilmentType::PICKUP)
                            STORE PICKUP
                        @elseif($fo->fulfilment_type === \App\Enums\FulfilmentType::QUICK)
                            QUICK EXPRESS
                        @else
                            STANDARD PARCEL
                        @endif
                    </div>
                    @if($fo->shipment?->awb)
                        <div style="font-size: 8.5px; font-weight: bold; margin-top: 3px;">AWB: {{ $fo->shipment->awb }}</div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="barcode">
            *{{ $fo->fulfilment_order_number }}*
        </div>

        @php
            $shipSnap = $fo->order?->address_snapshot ?? [];
            $shipDest = $fo->order?->customerAddress;
            $shipCityState = collect([
                $shipDest?->city ?? ($shipSnap['city'] ?? ''),
                $shipDest?->state ?? ($shipSnap['state'] ?? ''),
            ])->filter(fn ($v) => $v !== '')->implode(', ');
            $shipPincode = $shipDest?->pincode ?? ($shipSnap['pincode'] ?? '');
            $totalWeightKg = 0.0;
            foreach ($fo->items as $it) {
                $totalWeightKg += (((float) ($it->variant?->weight_grams ?? 500) / 1000.0) * max(1, (int) $it->qty));
            }
            $displayWeight = $fo->shipment?->weight ? (float) $fo->shipment->weight : max(0.5, round($totalWeightKg, 2));
        @endphp
        <div class="section">
            <div style="font-size: 9px; font-weight: bold; text-transform: uppercase;">SHIP TO:</div>
            <div style="font-size: 12px; font-weight: bold; margin: 2px 0;">
                {{ $shipDest?->name ?? ($shipSnap['name'] ?? 'Recipient') }}
            </div>
            <div>{{ $shipDest?->line1 ?? ($shipSnap['line1'] ?? '') }}</div>
            <div style="font-size: 11px; font-weight: bold; margin-top: 2px;">
                {{ $shipCityState }}@if($shipPincode !== '') - {{ $shipPincode }}@endif
            </div>
            <div>Phone: Privacy Protected ({{ active_logistics_name() }})</div>
        </div>

        <div class="section">
            <table width="100%">
                <tr>
                    <td width="50%">
                        <div style="font-size: 8px; color: #64748b;">PAYMENT MODE:</div>
                        <div style="font-size: 12px; font-weight: bold;">
                            {{ strtoupper($fo->order?->payment_method->value ?? 'ONLINE') }}
                        </div>
                    </td>
                    <td width="50%" style="text-align: right;">
                        <div style="font-size: 8px; color: #64748b;">COLLECT ON DELIVERY:</div>
                        <div style="font-size: 12px; font-weight: bold;">
                            {{ $fo->order?->payment_method === \App\Enums\PaymentMethod::COD ? '&#8377; ' . number_format((float) $fo->total, 2) : '&#8377; 0.00 (PREPAID)' }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div style="padding-top: 6px; font-size: 8.5px;">
            <table width="100%">
                <tr>
                    <td width="65%" style="vertical-align: top;">
                        <div style="font-weight: bold;">SHIPPER / RETURN TO:</div>
                        <div>{{ $fo->store?->name ?? $fo->seller?->business_name ?? setting('name', 'OneStall') }}</div>
                        @if($fo->store?->location)
                            <div>{{ $fo->store->location->city }}, {{ $fo->store->location->state }} - {{ $fo->store->location->pincode }}</div>
                        @endif
                        <div>{{ setting('name', 'OneStall') }} Logistics Network</div>
                    </td>
                    <td width="35%" style="vertical-align: top; text-align: right;">
                        <div><strong>Wt:</strong> {{ number_format($displayWeight, 2) }} kg</div>
                        <div><strong>Items:</strong> {{ max(1, (int) $fo->items->sum('qty')) }}</div>
                        <div><strong>Date:</strong> {{ ($fo->created_at ?? now())->format('d/m/Y') }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html>
