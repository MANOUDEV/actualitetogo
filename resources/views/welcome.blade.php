@extends('layouts.base')

@section('title', 'Accueil')

@section('meta_description', 'Togo actualité, votre nouvelle source d’information moderne pour tout savoir sur le Togo et l’actualité mondiale.')

@section('meta_keywords', 'Togo, actualité Togo, actualités, politique Togo, économie Togo, société Togo, international, Togo actualité')

@section('og_title', 'Togo actualité - Actualité du Togo et du monde')

@section('og_description', 'Découvrez les dernières actualités du Togo et du monde sur Togo actualité.')

@section('og_image', asset('assets/images/logo-togoactualite.png'))

@section('og_image_alt', 'Togo actualité - Actualité du Togo et du monde')

@section('twitter_title', 'Togo actualité - Actualité du Togo et du monde')

@section('twitter_description', 'Découvrez les dernières actualités du Togo et du monde sur Togo actualité.')

@section('twitter_image', asset('assets/images/logo-togoactualite.png'))

@section('twitter_image_alt', 'Togo actualité - Actualité du Togo et du monde')
    
@section('content')

    @include('includes.header')
    <main> 
        
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div id="app">
                        <politique-section></politique-section>
                    </div>
                </div>
                <div class="col-md-12">
                    <div id="app">
                        <economie-section></economie-section>
                    </div>
                </div>
                <div class="col-md-12">
                    <div id="app">
                        <ane-pas-manquer-section></ane-pas-manquer-section>
                    </div>
                </div>
                <div class="col-md-12">
                    <div id="app">
                        <first-section></first-section>
                    </div>
                </div>
            </div>
        </div>

    </main>
    <br>
    @include('includes.footer')

@endsection