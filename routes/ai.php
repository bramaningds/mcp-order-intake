<?php

use App\Mcp\Servers\ShopServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('shop', ShopServer::class);
Mcp::web('/mcp/shop', ShopServer::class)->middleware('throttle:60,1');
