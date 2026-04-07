

<?php $__env->startSection('konten'); ?>
    <div class="max-w-4xl mx-auto px-4 py-6">
        <div class="mb-8">
            <h2 class="text-3xl font-bold mb-2 capitalize"><?php echo e($book->name); ?></h2>
    
            <p class="text-gray-600 text-sm mb-4">
                By: 
                <a class="text-blue-600 hover:underline" href="/hall/author/<?php echo e($book->author->slug); ?>">
                    <?php echo e($book->author->name); ?>

                </a> 
                in 
                <a class="text-blue-600 hover:underline" href="/hall/category/<?php echo e($book->category->slug); ?>">
                    <?php echo e($book->category->name); ?>

                </a>
            </p>
    
            <?php if($book->cover): ?>
                <img src="<?php echo e(Storage::url($book->cover)); ?>" alt="" class="w-full object-cover rounded-md">
            <?php else: ?>
                <img src="https://picsum.photos/1200/400" alt="" class="w-full object-cover rounded-md">
            <?php endif; ?>
            
            <article class="prose max-w-none my-6">
                <?php echo $book->body; ?>

            </article>
    
            <a href="/hall" class="inline-block text-blue-500 hover:underline mt-4">← Back to blog</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\e-library\resources\views/book.blade.php ENDPATH**/ ?>