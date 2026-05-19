$(document).ready(function() {
    // Function to fetch blogs
    function fetchBlogs() {
        let search = $('#search').val();
        let category = $('#category').val();
        let dateFilter = $('#date_filter').val();

        $.ajax({
            url: 'ajax_filter.php',
            type: 'POST',
            data: {
                search: search,
                category: category,
                date_filter: dateFilter
            },
            beforeSend: function() {
                $('#blog-container').html('<div style="grid-column: 1/-1; text-align:center; padding:50px;">Loading blogs...</div>');
            },
            success: function(response) {
                $('#blog-container').html(response);
            },
            error: function() {
                $('#blog-container').html('<div style="grid-column: 1/-1; text-align:center; color:red;">Failed to load blogs.</div>');
            }
        });
    }

    // Initial load
    fetchBlogs();

    // Event listeners for dynamic filtering (no page reload)
    $('#search').on('keyup', function() {
        fetchBlogs();
    });

    $('#category, #date_filter').on('change', function() {
        fetchBlogs();
    });
});
