

		<link rel="stylesheet" href="city_axis/css/basic.css" type="text/css" />
		<link rel="stylesheet" href="city_axis/css/galleri.css" type="text/css" />
		 <!-- <link rel="stylesheet" href="css/white.css" type="text/css" /> -->
		<link rel="stylesheet" href="city_axis/css/black.css" type="text/css" />
		<!-- We only want the thunbnails to display when javascript is disabled -->
		<script type="text/javascript">document.write('<style>.noscript { display: none; }</style>');</script>		 
        <script type="text/javascript" src="city_axis/js/jquery-1.3.2.js"></script>
		<script type="text/javascript" src="city_axis/js/jquery.galleriffic.js"></script>
		<script type="text/javascript" src="city_axis/js/jquery.opacityrollover.js"></script>
		


		<div id="page">
			<div id="container">
				<!-- Start Advanced Gallery Html Containers -->				
				<div class="navigation-container">
					<div id="thumbs" class="navigation">
						<a class="pageLink prev" style="visibility: hidden;" href="#" title="Previous Page"></a>
					
						<ul id="galthumb" class="thumbs noscript">
                        
                        
                        <!---Start 01 part--->
                        
                         <li><a class='thumb' href=city_axis/images/gallary/srabonti.jpg title=Visioni ><img src=city_axis/images/gallary/srabonti_s.jpg alt=Visioni/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>City Axis Srabonti</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>Plot#20, Road#3,  Sector #13 Uttara, Dhaka</div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>A8- Storied Apartment Project </div></div></li>
                        
                        <li><a class='thumb' href=city_axis/images/gallary/shuprobha.jpg title=Visioni ><img src=city_axis/images/gallary/shuprobha_s.jpg alt=Visioni/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>Shuprobha</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>56-kakrail (Pioneer Road),Dhaka</div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>A7- Storied Apartment Project </div></div></li>
                        
                       <li><a class='thumb' href=city_axis/images/gallary/tarun_ nibash.jpg title=Visioni ><img src=city_axis/images/gallary/tarun_nibash_s.jpg alt=Visioni/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>City Axis Tarun Nibash</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>Plot-01, Block-D Bashundhara R/A, Dhaka</div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>A8- Storied Apartment Project </div></div></li>
                        
                        <li><a class='thumb' href=city_axis/images/gallary/hefazat.jpg title=Ventus ><img src=city_axis/images/gallary/hefazat_s.jpg alt=Ventus/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>City Axis Hefazat</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>Plot-187/2, Shah Ali Bagh, Mirput Section-1, Dhaka</div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>A11- Storied Apartment Project </div></div></li>
                        
                        <li><a class='thumb' href=city_axis/images/gallary/pubali_bank.jpg title=Ventus ><img src=city_axis/images/gallary/pubali_bank_s.jpg alt=Ventus/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>Pubali Bank</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>#</div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>#</div></div></li>
                        
                        <li><a class='thumb' href=city_axis/images/gallary/anindita.jpg title=Ventus ><img src=city_axis/images/gallary/anindita_s.jpg alt=Ventus/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>City Axis Anindita</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>Plot-100, Road-12,  Sector-10, Uttara, Dhaka</div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>A6- Storied Apartment Project </div></div></li>
                        
                        <li><a class='thumb' href=city_axis/images/gallary/taharira.jpg title=Ventus ><img src=city_axis/images/gallary/taharira_s.jpg alt=Ventus/></a><div class='caption'><div class='image-title'><span style='color: #FFFFFF'>Project Name: </span>City Axis Taharira</div><div class='image-desc'> <span style='color: #FFFFFF'>Address: </span>Plot#168, Road#2, Block#B
Eastern Housing Ltd. Phase#2 Pallabi, Mirpur </div><div class='download'><span style='color: #FFFFFF'>Project Status: </span>A6- Storied Apartment Project </div></div></li>
                                                
                        
                                                                      
                        </ul>
						<a class="pageLink next" style="visibility: hidden;" href="#" title="Next Page"></a>
					</div>
                    
                    
				</div>
				<div class="content">
					<div class="slideshow-container">
						<div id="controls" class="controls"></div>
						<div id="loading" class="loader"></div>
						<div id="slideshow" class="slideshow"></div>
					</div>
					<div id="caption" class="caption-container">
						<div class="photo-index"></div>
					</div>
				</div>
				<!-- End Gallery Html Containers -->
				<div style="clear: both;"></div>
			</div>
		</div>
		
		<script type="text/javascript">
		    jQuery(document).ready(function($) {

			
			
				// We only want these styles applied when javascript is enabled
				$('div.content').css('display', 'block');

				// Initially set opacity on thumbs and add
				// additional styling for hover effect on thumbs
				var onMouseOutOpacity = 0.67;
				$('#thumbs ul.thumbs li, div.navigation a.pageLink').opacityrollover({
					mouseOutOpacity:   onMouseOutOpacity,
					mouseOverOpacity:  1.0,
					fadeSpeed:         'fast',
					exemptionSelector: '.selected'
				});
				
				// Initialize Advanced Galleriffic Gallery
				var gallery = $('#thumbs').galleriffic({
					delay:                     2500,
					numThumbs:                 10,
					preloadAhead:              10,
					enableTopPager:            false,
					enableBottomPager:         false,
					imageContainerSel:         '#slideshow',
					controlsContainerSel:      '#controls',
					captionContainerSel:       '#caption',
					loadingContainerSel:       '#loading',
					renderSSControls:          true,
					renderNavControls:         true,
					playLinkText:              'Play Slideshow',
					pauseLinkText:             'Pause Slideshow',
					prevLinkText:              '&lsaquo; Previous Photo',
					nextLinkText:              'Next Photo &rsaquo;',
					nextPageLinkText:          'Next &rsaquo;',
					prevPageLinkText:          '&lsaquo; Prev',
					enableHistory:             true,
					autoStart:                 false,
					syncTransitions:           true,
					defaultTransitionDuration: 900,
					onSlideChange:             function(prevIndex, nextIndex) {
						// 'this' refers to the gallery, which is an extension of $('#thumbs')
						this.find('ul.thumbs').children()
							.eq(prevIndex).fadeTo('fast', onMouseOutOpacity).end()
							.eq(nextIndex).fadeTo('fast', 1.0);

						// Update the photo index display
						this.$captionContainer.find('div.photo-index')
							.html('Photo '+ (nextIndex+1) +' of '+ this.data.length);
					},
					onPageTransitionOut:       function(callback) {
						this.fadeTo('fast', 0.0, callback);
					},
					onPageTransitionIn:        function() {
						var prevPageLink = this.find('a.prev').css('visibility', 'hidden');
						var nextPageLink = this.find('a.next').css('visibility', 'hidden');
						
						// Show appropriate next / prev page links
						if (this.displayedPage > 0)
							prevPageLink.css('visibility', 'visible');

						var lastPage = this.getNumPages() - 1;
						if (this.displayedPage < lastPage)
							nextPageLink.css('visibility', 'visible');

						this.fadeTo('fast', 1.0);
					}
				});

				/**************** Event handlers for custom next / prev page links **********************/

				gallery.find('a.prev').click(function(e) {
					gallery.previousPage();
					e.preventDefault();
				});

				gallery.find('a.next').click(function(e) {
					gallery.nextPage();
					e.preventDefault();
				});

				/****************************************************************************************/


				function pageload(hash) {
					// alert("pageload: " + hash);
					// hash doesn't contain the first # character.
					if(hash) {
						$.galleriffic.gotoImage(hash);
					} else {
						gallery.gotoIndex(0);
					}
				}

				// Initialize history plugin.
				// The callback is called at once by present location.hash. 
				$.historyInit(pageload, "advanced.html");

				// set onlick event for buttons using the jQuery 1.3 live method
				$("a[rel='history']").live('click', function(e) {
					if (e.button != 0) return true;

					var hash = this.href;
					hash = hash.replace(/^.*#/, '');

					// moves to a new page. 
					// pageload is called at once. 
					// hash don't contain "#", "?"
					$.historyLoad(hash);

					return false;
				});

				/****************************************************************************************/
			});
		</script>

