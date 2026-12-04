<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/crm-sob-medida/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "CRM Sob Medida e Funil de Vendas | ON Solutions Brasil",
    "description": "CRM sob medida com contatos, conversas e propostas em um só lugar, funil de vendas e retorno automático. Peça seu orçamento direto no WhatsApp.",
    "keywords": "crm sob medida, crm personalizado, desenvolvimento de crm, funil de vendas, sistema de vendas, crm para empresas, gestão de leads e propostas",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "CRM Sob Medida e Funil de Vendas | ON Solutions Brasil",
    "og_description": "CRM sob medida com contatos, conversas e propostas em um só lugar, funil de vendas e retorno automático. Peça seu orçamento direto no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "CRM sob medida | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/on-solutions.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "CRM sob medida",
    "service_type": "Desenvolvimento de CRM",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$u8m3qhIeuWyIXDqP7cv1kOuIFaK/YWcL7ssftv5LzA48H8O1gdn4S"
  }
}
JSON;
return json_decode($json, true);
