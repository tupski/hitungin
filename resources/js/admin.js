import './bootstrap';

// Import Alpine.js
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// Import Hotwire Turbo
import * as Turbo from '@hotwired/turbo';
Turbo.start();

// Import ApexCharts for dashboard
import ApexCharts from 'apexcharts';
window.ApexCharts = ApexCharts;

// Import Tabler
import '@tabler/core';
