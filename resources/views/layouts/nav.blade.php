<ul>
    <li class="has-dropdown active menu-thumb">
        <a href="{{route("accueil.index")}}">
            Acceuil
        </a>
    </li>
    <li>
        <a href="{{route("apropos.index")}}">A propos</a>
    </li>
    <li>
        <a href="{{route("services.index")}}"> Services </a>
        <ul class="submenu">
            <li><a href="{{route("imprimerie.index")}}">Imprimerie</a></li>
            <li><a href="{{route("infographie.index")}}">Infographie</a></li>
            <li><a href="{{route("informatique.index")}}">Informatique</a></li>
            <li><a href="{{route("photosvideos.index")}}">Photos et Vidéos</a></li>
        </ul>
    </li>
    <li class="has-dropdown active">
        <a href="{{route("boutique.index")}}">Boutiques</a>
        <ul class="submenu">
            <li><a href="{{route("boutique.index")}}">Boutique en ligne</a></li>
            <li><a href="{{route("boutique.panier")}}">Voir son panier</a></li>
        </ul>
    </li>

    <li>
        <a href="{{route("blog.index")}}">
            Blog
        </a>
    </li>
    <li>
        <a href="{{route("contact.index")}}">Contact</a>
    </li>
</ul>
