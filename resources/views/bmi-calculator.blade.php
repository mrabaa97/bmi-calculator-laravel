<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .bmi-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .result-card {
            border-radius: 10px;
            background: rgba(255,255,255,0.9);
        }
    </style>
</head>
<body class="d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bmi-card">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="mb-0">🏋️ BMI Calculator</h2>
                </div>
                <div class="card-body p-4">

                    <!-- BMI Formula Info -->
                    <div class="alert alert-info text-center mb-4">
                        <strong>BMI = Weight (kg) / Height² (m²)</strong>
                    </div>

                    <!-- Input Form -->
                    <form action="{{ route('bmi.calculate') }}" method="POST">
                        @csrf

                        <!-- Unit Selection -->
                        <div class="mb-3">
                            <label class="form-label">Select Unit System:</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="unit" id="metric" value="metric" checked>
                                    <label class="form-check-label" for="metric">
                                        Metric (kg/m)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="unit" id="imperial" value="imperial">
                                    <label class="form-check-label" for="imperial">
                                        Imperial (lb/in)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Weight Input -->
                        <div class="mb-3">
                            <label for="weight" class="form-label">Weight:</label>
                            <div class="input-group">
                                <input type="number"
                                       step="0.01"
                                       class="form-control @error('weight') is-invalid @enderror"
                                       id="weight"
                                       name="weight"
                                       value="{{ old('weight') }}"
                                       required>
                                <span class="input-group-text unit-label" id="weight-unit">kg</span>
                            </div>
                            @error('weight')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Height Input -->
                        <div class="mb-4">
                            <label for="height" class="form-label">Height:</label>
                            <div class="input-group">
                                <input type="number"
                                       step="0.01"
                                       class="form-control @error('height') is-invalid @enderror"
                                       id="height"
                                       name="height"
                                       value="{{ old('height') }}"
                                       required>
                                <span class="input-group-text unit-label" id="height-unit">m</span>
                            </div>
                            @error('height')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                            Calculate BMI
                        </button>
                    </form>

                    <!-- Results Section -->
                    @if(isset($bmi))
                        <div class="result-card mt-4 p-4">
                            <h3 class="text-center mb-3">Your Results</h3>
                            <div class="text-center mb-3">
                                <div class="display-1 fw-bold {{ $color ?? 'text-primary' }}">
                                    {{ $bmi }}
                                </div>
                                <p class="lead">BMI Score</p>
                            </div>

                            <div class="alert {{ $color ?? 'bg-primary' }} text-white text-center">
                                <h4 class="alert-heading">{{ $category ?? '' }}</h4>
                                <p class="mb-0">{{ $message ?? '' }}</p>
                            </div>

                            <!-- BMI Categories Reference -->
                            <div class="mt-4">
                                <h5>BMI Categories:</h5>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Underweight
                                        <span class="badge bg-primary">Less than 18.5</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Normal weight
                                        <span class="badge bg-success">18.5 - 24.9</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Overweight
                                        <span class="badge bg-warning">25 - 29.9</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Obese
                                        <span class="badge bg-danger">30 or greater</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const metricRadio = document.getElementById('metric');
        const imperialRadio = document.getElementById('imperial');
        const weightUnit = document.getElementById('weight-unit');
        const heightUnit = document.getElementById('height-unit');

        function updateUnits() {
            if (metricRadio.checked) {
                weightUnit.textContent = 'kg';
                heightUnit.textContent = 'm';
                document.getElementById('weight').step = '0.1';
                document.getElementById('height').step = '0.01';
            } else {
                weightUnit.textContent = 'lb';
                heightUnit.textContent = 'in';
                document.getElementById('weight').step = '0.1';
                document.getElementById('height').step = '0.1';
            }
        }

        metricRadio.addEventListener('change', updateUnits);
        imperialRadio.addEventListener('change', updateUnits);
    });
</script>
</body>
</html>
