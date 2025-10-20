<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Cook like  Lao Xiang Ji writes simple recipes of everyday Chinese home food and some other Asian food, and shares ideas of meal preparation and choice of seasonal ingredient." />
        <meta name="author" content="Arfan - arfan67@gmail.com" />

        <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon//favicon-16x16.png">
        <link rel="manifest" href="/site.webmanifest">

        <title>Cook like Lao Xiang Ji - <?php echo $pageTitle ?? 'Chinese & Asian Home Cooking'; ?></title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="/cookwithjxl/css/bootstrap-icons.css" rel="stylesheet" />
        <link href="/cookwithjxl/css/styles.css" rel="stylesheet" />
        <link href="/cookwithjxl/css/navbar.css" rel="stylesheet" />
        <link href="/cookwithjxl/css/custom.css" rel="stylesheet" />
    </head>

<body class="d-flex flex-column h-100">
        <main class="flex-shrink-0">
         

  <script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en', // Change this to your website's primary language
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
    includedLanguages: 'en,es,fr,de,zh-CN,ar,pt,ru,ja,hi,ko,it,nl,pl,tr,vi,sv,th,el,id,ur,fa',
  }, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


            <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="/">
                <i class="fas fa-rocket me-2"></i>Cook Like Lao Xiang Ji 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/"><i class="fas fa-mobile-alt me-1"></i> Home</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link active" href="/about-us"><i class="fas fa-info-circle me-1"></i> About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/our-blog"><i class="fas fa-question-circle me-1"></i> Blog</a>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownPortfolio" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-th me-1"></i> Categories 
                        </a>
                        <?php  $categories = getCategories(); ?>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownPortfolio">
                             <?php foreach ($categories as $category): 
                                    $slug = $category['slug'];
                                ?> 
                            <li><a class="dropdown-item" href="<?php echo "/category/" . $category['slug']; ?>"><?php echo $category['title']; ?></a></li>
                            <?php endforeach ?>
                        </ul>
                    </li>

                    

                </ul>
                <div class="d-flex ms-lg-3">
                    <a class="btn btn-signin" href="#" style="background:blue; color:white !important">
                        <i class="fas fa-mobile-alt me-2"></i>Get The App
                    </a>
                </div>
                <div class="d-flex ms-lg-3">
                    <div id="google_translate_element"></div>
                </div>
            </div>
        </div>
    </nav>