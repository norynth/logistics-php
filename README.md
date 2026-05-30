# Norynth Logistics PHP SDK

```bash
composer require norynth/logistics-php
```

## Usage

```php
use Norynth\Logistics\Client;

$client = new Client([
    'api_key' => 'nk_live_xxxxxxxxxxxx',
]);

// Track a shipment
$shipment = $client->tracking->track([
    'carrier' => 'fedex',
    'tracking_number' => '7945XXXXXX',
]);

echo $shipment['status']; // "in_transit"
```

## Documentation

Full API reference: https://logistics.norynth.com/docs

## License

MIT
