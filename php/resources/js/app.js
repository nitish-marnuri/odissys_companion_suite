require('./bootstrap')

import Chart from 'chart.js/auto'

window.Chart = Chart

import Alpine from 'alpinejs'
import Clipboard from "@ryangjchandler/alpine-clipboard"
import persist from '@alpinejs/persist'

Alpine.plugin(Clipboard)
Alpine.plugin(persist)
window.Alpine = Alpine
Alpine.start()
