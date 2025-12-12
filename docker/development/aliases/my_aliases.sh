#!/bin/bash
# Arquivo de aliases montado via volume - Edite livremente!

alias nova='echo "champagne supernova in the sky"'
alias supersonic='echo "give me gin and tonic"'

# ======================
# ALIASES LARAVEL
# ======================
alias art='php artisan'
alias migrate='php artisan migrate'
alias migrate:fresh='php artisan migrate:fresh'
alias migrate:refresh='php artisan migrate:refresh'
alias tinker='php artisan tinker'
alias test='php artisan test'
alias test:pest='php artisan test --parallel'
alias route:list='php artisan route:list --except-vendor'
alias db:seed='php artisan db:seed'
alias make:model='php artisan make:model'
alias make:controller='php artisan make:controller'
alias make:middleware='php artisan make:middleware'

# ======================
# ALIASES DOCKER/COMPOSE
# ======================
alias dc='docker compose -f compose.dev.yaml'
alias dcup='docker compose -f compose.dev.yaml up -d'
alias dcdown='docker compose -f compose.dev.yaml down'
alias dclogs='docker compose -f compose.dev.yaml logs -f'
alias dps='docker ps --format "table {{.ID}}\t{{.Names}}\t{{.Status}}\t{{.Ports}}"'
alias dpsa='docker ps -a --format "table {{.ID}}\t{{.Names}}\t{{.Status}}\t{{.Ports}}"'

# ======================
# ALIASES SISTEMA
# ======================
alias ll='ls -la --color=auto'
alias la='ls -A'
alias l='ls -CF'
alias ..='cd ..'
alias ...='cd ../..'
alias ....='cd ../../..'
alias ~='cd ~'
alias c='clear'
alias h='history'

# ======================
# ALIASES GIT
# ======================
alias gs='git status'
alias ga='git add'
alias gc='git commit'
alias gcm='git commit -m'
alias gp='git push'
alias gpl='git pull'
alias gco='git checkout'
alias gb='git branch'
alias gl='git log --oneline --graph'

# ======================
# ALIASES PHP/COMPOSER
# ======================
alias composer='php /usr/local/bin/composer'
alias ci='composer install'
alias cu='composer update'
alias cr='composer require'
alias ct='composer test'

# ======================
# ALIASES NODE/NPM
# ======================
alias nr='npm run'
alias ni='npm install'
alias ns='npm start'
alias nd='npm run dev'
alias nb='npm run build'
alias nt='npm test'

# ======================
# FUNÇÕES ÚTEIS
# ======================
# Navega para /var/www e lista conteúdo
proj() {
    cd /var/www && ll
}

# Limpa cache do Laravel
cache-clear() {
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    echo "✅ Cache limpo!"
}

# Carrega aliases e mostra mensagem
echo "✅ Aliases carregados em: $(date)"
