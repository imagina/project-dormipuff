@php
  $categories = icommerce_geCategories(['take' => 28, 'filter' => ['ids' => setting('custom::banner-categories')]]);
   $arrayCategories = json_decode(json_encode($categories), true);
  $categoriesBySection = array_chunk($arrayCategories, 4);
@endphp

<div id="bannersCategories">
  <div class="container">
    <div class="row">
      @foreach($categoriesBySection as $index =>$section)
        <div
          class="categories my-3 @if(($index % 2) !== 0) rtl @endif d-flex align-items-center justify-content-center w-100">
          @if(count($section) === 4)
            <div class="col-12 d-flex flex-wrap justify-content-center align-items-center">
              @php
                $srcs = [];
                foreach($section as $category) {
                      if(isset($category['files'][0]['pivot']['zone'] ) && $category['files'][0]['pivot']['zone'] === 'mainimage'){
                    $srcs[] = $category['files'][0]['path_string'] ?? '/assets/media/default.jpg';
                    }else{
                    $srcs[]  ='/assets/media/default.jpg';
                    }
                }
              @endphp
              <div class="col-12 col-lg-6 mb-4 mb-lg-0 large-img d-lg-block d-flex position-relative">
                
                <a href="/tienda/c/{{$section[0]['translations'][0]['slug']}}" target="_self">
                  <div class="title-category position-absolute">
                    {!! $section[0]['title'] !!}
                  </div>
                  <picture>
                    <img
                      src="{{$srcs[0]}}"
                      alt="{{$srcs[0]}}"
                      class="img-category"/>
                  </picture>
                </a>
              </div>
              
              <div class="col-12 col-lg-6 group-img">
                <div class="row h-100">
                  <div class="col-12 top-img px-0 mb-3 d-lg-block d-flex position-relative">
                    <a href="/tienda/c/{{$section[1]['translations'][0]['slug']}}" target="_self">
                      <div class="title-category position-absolute">
                        {!! $section[1]['title'] !!}
                      </div>
                      <picture>
                        <img
                          src="{{$srcs[1]}}"
                          alt="{{$srcs[1]}}"
                          class="img-category"/>
                      </picture>
                    </a>
                  </div>
                  <div class="row bottom-img no-gutters">
                    <div class="col-sm-6 item mb-3 mb-sm-0 position-relative">
                      <a href="/tienda/c/{{$section[2]['translations'][0]['slug']}}" target="_self">
                        <div class="title-category position-absolute">
                          {!! $section[2]['title'] !!}
                        </div>
                        <picture class="@if(($index % 2) !== 0) ml-sm-2 @else mr-sm-2 @endif">
                          <img
                            src="{{$srcs[2]}}"
                            alt="{{$srcs[2]}}"
                            class="img-category"/>
                        </picture>
                      </a>
                    </div>
                    <div class="col-sm-6 item position-relative">
                      <a href="/tienda/c/{{$section[3]['translations'][0]['slug']}}" target="_self">
                        <div class="title-category position-absolute">
                          {!! $section[3]['title'] !!}
                        </div>
                        <picture class="@if(($index % 2) !== 0) mr-sm-2 @else ml-sm-2 @endif">
                          <img
                            src="{{$srcs[3]}}"
                            alt="{{$srcs[3]}}"
                            class="img-category"/>
                        </picture>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @else
            <div class="col-12 mb-4 list-categories">
              <div class="row justify-content-center align-items-center">
                @foreach($section as  $category)
                  @php
                    $src = '';
                       if(isset($category['files'][0]['pivot']['zone'] ) && $category['files'][0]['pivot']['zone'] === 'mainimage'){
                        $src = $category['files'][0]['path_string'] ?? '/assets/media/default.jpg';
                        }else{
                        $src  ='/assets/media/default.jpg';
                        }
                  @endphp
                  <div class="col-auto px-2 position-relative"
                  style="flex-basis: 1/{{count($section)}}"
                  >
                    <a href="/tienda/c/{{$category['translations'][0]['slug']}}" target="_self">
                      
                      <div class="title-category position-absolute">
                        {!! $category['title'] !!}
                      </div>
                      <picture>
                        <img
                          src="{{$src}}"
                          alt="{{$src}}"
                          class="img-category"/>
                      </picture>
                    </a>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      @endforeach
    
    </div>
  </div>
</div>
<style>
  #bannersCategories .rtl{
    direction: rtl;
  }

  #bannersCategories .categories a{
    margin-inline: auto;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  #bannersCategories .categories img{
    border-radius: 20px;
    width: 100%;
    height: 100%;
    position: relative;
    cursor: pointer;
    margin: auto;
  }

  #bannersCategories .categories picture{
    width: 100%;
    height: 100%;
    position: relative;
    display: block;
    border-radius: 20px;
    overflow: hidden;
    transition: .4s;
  }

  #bannersCategories .categories picture:hover{
    transform: rotate(2deg) scale(1.02);
  }

  #bannersCategories .categories picture::before{
    content: "";
    width: 100%;
    height: 100%;
    position: absolute;
    z-index: 1;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0.76%, rgba(0, 0, 0, 0.4) 100%);
    inset: 0;
    pointer-events: none;
    border-radius: 20px;
  }

  #bannersCategories .categories .large-img img{
    max-height: 550px;
    aspect-ratio: 100/63;
  }

  #bannersCategories .categories .group-img .top-img{
    height: 40%;
  }

  #bannersCategories .categories .group-img .top-img img{
    aspect-ratio: 100/32;
  }

  #bannersCategories .categories .group-img .bottom-img{
    height: 60%;
  }

  #bannersCategories .categories .group-img .bottom-img img{
    aspect-ratio: 100/51;
  }

  #bannersCategories .categories .list-categories img{
    max-height: 300px;
  }

  #bannersCategories .categories .title-category{
    font-weight: 800;
    font-size: 1.5vw;
    line-height: 100%;
    text-align: center;
    padding-bottom: 40px;
    bottom: 0;
    z-index: 3;
    color: #fff;
    transition: .3s;
  }

  #bannersCategories .categories .title-category:hover{
    color: #fff !important;
    text-shadow: 3px 3px 5px #fff;
  }

  @media (max-width: 992px){
    #bannersCategories .categories .large-img img{
      max-width: 530px;
      margin-inline: auto;
    }

    #bannersCategories .categories .group-img .top-img a{
      max-width: 85%;
    }

    #bannersCategories .categories .group-img .top-img img{
      margin-inline: auto;
      max-height: 300px;
      aspect-ratio: 100/45;
    }

    #bannersCategories .categories .title-category{
      font-size: 30px;
      padding-bottom: 20px;
    }
  }

  @media (max-width: 768px){
    #bannersCategories .categories .group-img .bottom-img img{
      aspect-ratio: 100/61;
    }

    #bannersCategories .categories .group-img .top-img img{
      aspect-ratio: 100/60;
      max-width: 100%;
    }

    #bannersCategories .categories .title-category{
      font-size: 20px;
      padding-bottom: 15px;
    }
  }
</style>
