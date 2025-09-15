<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>System Settings</h1>
        <a href="/CODEDTECH_POS/settings" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Settings
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">System Configuration</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($success)): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="/CODEDTECH_POS/settings/system">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="currency_symbol" class="form-label">Currency Symbol</label>
                                    <select class="form-select" id="currency_symbol" name="currency_symbol">
                                        <?php
                                        $currencies = [
                                            '₵' => '🇬🇭 GHS - Ghanaian Cedi (₵)',
                                            '$' => '🇺🇸 USD - US Dollar ($)',
                                            '€' => '🇪🇺 EUR - Euro (€)',
                                            '£' => '🇬🇧 GBP - British Pound (£)',
                                            '₦' => '🇳🇬 NGN - Nigerian Naira (₦)',
                                            'KSh' => '🇰🇪 KES - Kenyan Shilling (KSh)',
                                            'R' => '🇿🇦 ZAR - South African Rand (R)',
                                            '₹' => '🇮🇳 INR - Indian Rupee (₹)',
                                            '¥' => '🇯🇵 JPY - Japanese Yen (¥)',
                                            '₩' => '🇰🇷 KRW - Korean Won (₩)',
                                            '₫' => '🇻🇳 VND - Vietnamese Dong (₫)',
                                            '฿' => '🇹🇭 THB - Thai Baht (฿)',
                                            'RM' => '🇲🇾 MYR - Malaysian Ringgit (RM)',
                                            '₱' => '🇵🇭 PHP - Philippine Peso (₱)',
                                            '₺' => '🇹🇷 TRY - Turkish Lira (₺)',
                                            '₽' => '🇷🇺 RUB - Russian Ruble (₽)',
                                            'zł' => '🇵🇱 PLN - Polish Złoty (zł)',
                                            'kr' => '🇸🇪 SEK - Swedish Krona (kr)',
                                            'CHF' => '🇨🇭 CHF - Swiss Franc (CHF)',
                                            'C$' => '🇨🇦 CAD - Canadian Dollar (C$)',
                                            'A$' => '🇦🇺 AUD - Australian Dollar (A$)',
                                            'NZ$' => '🇳🇿 NZD - New Zealand Dollar (NZ$)',
                                            'MX$' => '🇲🇽 MXN - Mexican Peso (MX$)',
                                            'R$' => '🇧🇷 BRL - Brazilian Real (R$)',
                                            'ARS' => '🇦🇷 ARS - Argentine Peso (ARS)',
                                            'CLP' => '🇨🇱 CLP - Chilean Peso (CLP)',
                                            'COP' => '🇨🇴 COP - Colombian Peso (COP)',
                                            'PEN' => '🇵🇪 PEN - Peruvian Sol (PEN)'
                                        ];
                                        $currentCurrency = isset($settings['currency_symbol']) ? $settings['currency_symbol'] : '$';
                                        foreach ($currencies as $symbol => $label) {
                                            $selected = ($currentCurrency == $symbol) ? 'selected' : '';
                                            echo "<option value=\"$symbol\" $selected>$label</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_format" class="form-label">Date Format</label>
                                    <select class="form-select" id="date_format" name="date_format">
                                        <option value="Y-m-d" <?php echo (isset($settings['date_format']) && $settings['date_format'] == 'Y-m-d') ? 'selected' : ''; ?>>YYYY-MM-DD</option>
                                        <option value="d/m/Y" <?php echo (isset($settings['date_format']) && $settings['date_format'] == 'd/m/Y') ? 'selected' : ''; ?>>DD/MM/YYYY</option>
                                        <option value="m/d/Y" <?php echo (isset($settings['date_format']) && $settings['date_format'] == 'm/d/Y') ? 'selected' : ''; ?>>MM/DD/YYYY</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="time_format" class="form-label">Time Format</label>
                                    <select class="form-select" id="time_format" name="time_format">
                                        <option value="h:i A" <?php echo (isset($settings['time_format']) && $settings['time_format'] == 'h:i A') ? 'selected' : ''; ?>>12-hour (e.g., 02:30 PM)</option>
                                        <option value="H:i" <?php echo (isset($settings['time_format']) && $settings['time_format'] == 'H:i') ? 'selected' : ''; ?>>24-hour (e.g., 14:30)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="default_role" class="form-label">Default User Role</label>
                                    <select class="form-select" id="default_role" name="default_role">
                                        <option value="cashier" <?php echo (isset($settings['default_role']) && $settings['default_role'] == 'cashier') ? 'selected' : ''; ?>>Cashier</option>
                                        <option value="manager" <?php echo (isset($settings['default_role']) && $settings['default_role'] == 'manager') ? 'selected' : ''; ?>>Manager</option>
                                        <option value="admin" <?php echo (isset($settings['default_role']) && $settings['default_role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="enable_registration" name="enable_registration" value="1"
                                            <?php echo (isset($settings['enable_registration']) && $settings['enable_registration'] == '1') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="enable_registration">
                                            Enable User Registration
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="default_discount" class="form-label">Default Discount (%)</label>
                                    <input type="number" class="form-control" id="default_discount"
                                        name="default_discount" step="0.01" min="0" max="100"
                                        value="<?php echo isset($settings['default_discount']) ? htmlspecialchars($settings['default_discount']) : '0'; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="default_tax" class="form-label">Default Tax (%)</label>
                                    <input type="number" class="form-control" id="default_tax" name="default_tax"
                                        step="0.01" min="0" max="100"
                                        value="<?php echo isset($settings['default_tax']) ? htmlspecialchars($settings['default_tax']) : '0'; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pagination_limit" class="form-label">Pagination Limit</label>
                                    <input type="number" class="form-control" id="pagination_limit"
                                        name="pagination_limit" min="5" max="100"
                                        value="<?php echo isset($settings['pagination_limit']) ? htmlspecialchars($settings['pagination_limit']) : '25'; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="low_stock_threshold" class="form-label">Low Stock Threshold</label>
                                    <input type="number" class="form-control" id="low_stock_threshold"
                                        name="low_stock_threshold" min="0"
                                        value="<?php echo isset($settings['low_stock_threshold']) ? htmlspecialchars($settings['low_stock_threshold']) : '10'; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="invoice_prefix" class="form-label">Invoice Prefix</label>
                                    <input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix"
                                        maxlength="10"
                                        value="<?php echo isset($settings['invoice_prefix']) ? htmlspecialchars($settings['invoice_prefix']) : 'INV-'; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="timezone" class="form-label">Timezone</label>
                                    <select class="form-select" id="timezone" name="timezone">
                                        <?php
                                        $timezones = [
                                            'UTC' => 'UTC',
                                            'America/New_York' => 'Eastern Time',
                                            'America/Chicago' => 'Central Time',
                                            'America/Denver' => 'Mountain Time',
                                            'America/Los_Angeles' => 'Pacific Time',
                                            'Europe/London' => 'London',
                                            'Europe/Paris' => 'Paris',
                                            'Asia/Tokyo' => 'Tokyo',
                                            'Asia/Shanghai' => 'Shanghai',
                                            'Australia/Sydney' => 'Sydney'
                                        ];
                                        $currentTimezone = isset($settings['timezone']) ? $settings['timezone'] : 'UTC';
                                        foreach ($timezones as $value => $label) {
                                            $selected = ($currentTimezone == $value) ? 'selected' : '';
                                            echo "<option value=\"$value\" $selected>$label</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Save System Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Help</h5>
                </div>
                <div class="card-body">
                    <h6>System Configuration</h6>
                    <p class="text-muted small">Configure global system settings that affect the entire application.</p>

                    <h6>Currency & Formatting</h6>
                    <p class="text-muted small">Set the currency symbol and date format used throughout the system.</p>

                    <h6>Defaults</h6>
                    <p class="text-muted small">Configure default values for discounts, taxes, and other common
                        settings.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">