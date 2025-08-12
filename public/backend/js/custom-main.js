//    Category slug 
   document.getElementById("category").addEventListener("keyup", function () {
        let category = this.value;

        // Slug তৈরি
        let slug = category.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')      
            .replace(/\s+/g, '-')              
            .replace(/-+/g, '-');            

        document.getElementById("slug").value = slug;
    });