Add-Type -AssemblyName System.Drawing

$ErrorActionPreference = "Stop"

$root = Resolve-Path (Join-Path $PSScriptRoot "..")
$publicStorage = Join-Path $root "public\storage"
$galleryDir = Join-Path $publicStorage "products\gallery"
New-Item -ItemType Directory -Force -Path $galleryDir | Out-Null

$productsJson = php -r "require 'vendor/autoload.php'; `$app=require 'bootstrap/app.php'; `$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo json_encode(App\Models\Product::where('status',1)->orderBy('id')->get(['id','name','image'])->toArray());"
$products = $productsJson | ConvertFrom-Json

function Draw-ProductVariant {
    param(
        [Parameter(Mandatory = $true)][string]$Source,
        [Parameter(Mandatory = $true)][string]$Destination,
        [Parameter(Mandatory = $true)][int]$Variant
    )

    $sourceImage = [System.Drawing.Image]::FromFile($Source)
    try {
        $canvasSize = 900
        $canvas = New-Object System.Drawing.Bitmap $canvasSize, $canvasSize
        $graphics = [System.Drawing.Graphics]::FromImage($canvas)

        try {
            $graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
            $graphics.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
            $graphics.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
            $graphics.CompositingQuality = [System.Drawing.Drawing2D.CompositingQuality]::HighQuality

            if ($Variant -eq 3) {
                $graphics.Clear([System.Drawing.Color]::FromArgb(248, 249, 250))
                $pen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(235, 238, 242)), 2
                $graphics.DrawRectangle($pen, 55, 55, 790, 790)
                $pen.Dispose()
            } else {
                $graphics.Clear([System.Drawing.Color]::White)
            }

            $scale = 0.78
            if ($Variant -eq 3) {
                $scale = 0.92
            }

            $sourceRatio = $sourceImage.Width / $sourceImage.Height
            $targetWidth = [int]($canvasSize * $scale)
            $targetHeight = [int]($targetWidth / $sourceRatio)

            if ($targetHeight -gt [int]($canvasSize * $scale)) {
                $targetHeight = [int]($canvasSize * $scale)
                $targetWidth = [int]($targetHeight * $sourceRatio)
            }

            $x = [int](($canvasSize - $targetWidth) / 2)
            $y = [int](($canvasSize - $targetHeight) / 2)

            if ($Variant -eq 1) {
                $graphics.TranslateTransform($canvasSize / 2, $canvasSize / 2)
                $graphics.RotateTransform(-4)
                $graphics.ScaleTransform(0.96, 1)
                $graphics.DrawImage($sourceImage, -($targetWidth / 2), -($targetHeight / 2), $targetWidth, $targetHeight)
                $graphics.ResetTransform()
            } elseif ($Variant -eq 2) {
                $graphics.TranslateTransform($canvasSize / 2, $canvasSize / 2)
                $graphics.RotateTransform(4)
                $graphics.ScaleTransform(-0.96, 1)
                $graphics.DrawImage($sourceImage, -($targetWidth / 2), -($targetHeight / 2), $targetWidth, $targetHeight)
                $graphics.ResetTransform()
            } else {
                $graphics.DrawImage($sourceImage, $x, $y, $targetWidth, $targetHeight)
            }

            $canvas.Save($Destination, [System.Drawing.Imaging.ImageFormat]::Png)
        } finally {
            $graphics.Dispose()
            $canvas.Dispose()
        }
    } finally {
        $sourceImage.Dispose()
    }
}

$galleryMap = @{}

foreach ($product in $products) {
    if ([string]::IsNullOrWhiteSpace($product.image)) {
        continue
    }

    $sourcePath = Join-Path $publicStorage $product.image
    if (!(Test-Path -LiteralPath $sourcePath)) {
        Write-Warning "Missing source image for product $($product.id): $($product.image)"
        continue
    }

    $paths = @()
    for ($variant = 1; $variant -le 3; $variant++) {
        $fileName = "product-$($product.id)-gallery-$variant.png"
        $destinationPath = Join-Path $galleryDir $fileName
        Draw-ProductVariant -Source $sourcePath -Destination $destinationPath -Variant $variant
        $paths += "products/gallery/$fileName"
    }

    $galleryMap[[string]$product.id] = $paths
}

$galleryJson = $galleryMap | ConvertTo-Json -Depth 4 -Compress
$encodedGalleryJson = [Convert]::ToBase64String([System.Text.Encoding]::UTF8.GetBytes($galleryJson))

php -r "require 'vendor/autoload.php'; `$app=require 'bootstrap/app.php'; `$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); `$map=json_decode(base64_decode('$encodedGalleryJson'), true); Illuminate\Support\Facades\DB::transaction(function() use (`$map) { foreach (`$map as `$productId => `$images) { App\Models\ProductImage::where('product_id', `$productId)->delete(); foreach (`$images as `$image) { App\Models\ProductImage::create(['product_id' => `$productId, 'image' => `$image]); } } }); echo count(`$map).' product galleries rebuilt'.PHP_EOL;"
