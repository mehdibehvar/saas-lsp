
$(function(){
    $('#lazyImage').on( "load", function() {
        removeSnniper()
      } );

      function removeSnniper(t) {
        GalleryUtils.changedGalleryScreen();
    }
})

   
