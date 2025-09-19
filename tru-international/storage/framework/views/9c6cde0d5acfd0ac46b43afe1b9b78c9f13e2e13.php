
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('pages.components.pages.tradegeek.module', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="main">
        <section id="ec-landing-section" class="ec-landing-section">
            <div class="ec-landing-section-container w-100 mx-auto mb-3">
                <div class="ec-landing-section-first-div my-auto">
                    <div class="d-flex my-auto" style="flex-wrap: wrap">
                        <a class="breadcrumb-nav-link topic-nav-link my-auto" href="/tradegeek"><?php echo e(ucwords($educationTopic-> name_topic)); ?></a>
                        <div class="breadcrumb-nav-divider d-flex">
                            <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 9 16" fill="none">
                                <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"></path>
                            </svg>
                        </div>
                        <a class="breadcrumb-nav-link difficulty-nav-link" href="/tradegeek/<?php echo e($educationTopic-> name_topic); ?>"><?php echo e(ucwords($educationLevel-> name_level)); ?></a>
                        <div class="breadcrumb-nav-divider d-flex">
                            <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 9 16" fill="none">
                                <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"></path>
                            </svg>
                        </div>
                    </div>
                    <h1 class="course-title-page">Course <?php echo e($educationCourse-> sort_id); ?> : <?php echo e($educationCourse-> name_course); ?></h1>
                </div>
            </div>
        </section>
        <div class="section-divider w-100"></div>
        <section id="ec-second-section" class="ec-second-section">
            <div class="ec-second-section-container w-100 mx-auto">
                <div class="ec-second-section-loader w-100 mx-auto">
                    <div class="ec-second-section-first-div w-100 mx-auto">
                        <?php if($educationModules->isEmpty()): ?>
                            <div class="text-center Module-item-description">No Available Lesson</div>
                        <?php else: ?>
                            <div class="accordion accordion-flush" id="accordion">
                                <?php $__currentLoopData = $educationModules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse-<?php echo e($module->Hashed_id); ?>" aria-expanded="true" aria-controls="flush-collapse-<?php echo e($module->Hashed_id); ?>" <?php if($module->lessons->isEmpty()): ?> disabled <?php endif; ?>>
                                                <div class="accordion-text">
                                                    <div class="Module-item-title">Module <?php echo e($module-> sort_id); ?>: <?php echo e($module->name_module); ?></div>
                                                    <?php if($module->lessons->isEmpty()): ?>
                                                        <div class="Module-item-description d-flex" id="module-description-<?php echo e($module->Hashed_id); ?>">Coming Soon...</div>
                                                    <?php else: ?>
                                                        <div class="Module-item-description d-flex" id="module-description-<?php echo e($module->Hashed_id); ?>"><?php echo e($module->lessons->count()); ?> Lesson | <?php echo e($module->lessons->sum('time_lesson')); ?> Minutes | <?php echo e($educationLevel->name_level); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </button>
                                        </h2>
                                        <div id="flush-collapse-<?php echo e($module->Hashed_id); ?>" class="accordion-collapse collapse" data-bs-parent="#accordion-<?php echo e($module->Hashed_id); ?>">
                                            <div class="accordion-body">
                                                <?php if($module->lessons->isEmpty()): ?>
                                                    <div class="Module-item-description d-flex" id="module-description-<?php echo e($module->Hashed_id); ?>">Coming Soon...</div>
                                                <?php else: ?>
                                                    <?php $__currentLoopData = $module->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if($lesson->slug_lesson): ?>
                                                            <a href="/tradegeek/<?php echo e($educationTopic->name_topic); ?>/<?php echo e($educationCourse->course_slug); ?>/<?php echo e($lesson->slug_lesson); ?>" class="d-flex lesson-div">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32" fill="none" class="my-auto">
                                                                    <circle opacity="0.2" cx="16" cy="16" r="16" transform="rotate(90 16 16)"></circle>
                                                                    <path d="M12.7595 25.0455C12.2654 25.4698 11.515 25.4202 11.083 24.9353C10.6514 24.45 10.7019 23.713 11.1957 23.2887L19.6767 16.0008L11.1952 8.71254C10.701 8.28829 10.651 7.5513 11.0825 7.06639C11.5145 6.58104 12.2649 6.53148 12.7591 6.95573L22.262 15.1224C22.5199 15.3437 22.6679 15.6642 22.6679 16.0008C22.6679 16.3375 22.5199 16.6575 22.262 16.8793L12.7595 25.0455Z"></path>
                                                                </svg>
                                                                <div class="Lesson-title" >Lesson <?php echo e($lesson->sort_id); ?>: <?php echo e($lesson->name_lesson); ?></div>
                                                                <div class="Lesson-time ms-auto"><?php echo e($lesson->time_lesson); ?> Minutes</div>
                                                            </a>
                                                        <?php else: ?>
                                                            <div class="d-flex lesson-div disabled">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32" fill="none" class="my-auto">
                                                                    <circle opacity="0.2" cx="16" cy="16" r="16" transform="rotate(90 16 16)"></circle>
                                                                    <path d="M12.7595 25.0455C12.2654 25.4698 11.515 25.4202 11.083 24.9353C10.6514 24.45 10.7019 23.713 11.1957 23.2887L19.6767 16.0008L11.1952 8.71254C10.701 8.28829 10.651 7.5513 11.0825 7.06639C11.5145 6.58104 12.2649 6.53148 12.7591 6.95573L22.262 15.1224C22.5199 15.3437 22.6679 15.6642 22.6679 16.0008C22.6679 16.3375 22.5199 16.6575 22.262 16.8793L12.7595 25.0455Z"></path>
                                                                </svg>
                                                                <div class="Lesson-title">Lesson <?php echo e($lesson->sort_id); ?>: <?php echo e($lesson->name_lesson); ?></div>
                                                                <div class="Lesson-time ms-auto"><?php echo e($lesson->time_lesson); ?> Minutes</div>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                        <div class="ec-second-section-Next d-flex">
                            <?php if($educationCoursePrev): ?>
                            <a href="<?php echo e($educationCoursePrev); ?>" class="d-flex me-auto ec-second-section-Previous-text" style="cursor: pointer">
                                <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="9" height="20" viewBox="0 0 15 26" fill="none">
                                    <path d="M0.762574 14.2374C0.0791562 13.554 0.0791562 12.446 0.762574 11.7626L11.8995 0.625631C12.5829 -0.057786 13.6909 -0.057786 14.3744 0.625631C15.0578 1.30905 15.0578 2.41709 14.3744 3.1005L4.4749 13L14.3744 22.8995C15.0578 23.5829 15.0578 24.691 14.3744 25.3744C13.6909 26.0578 12.5829 26.0578 11.8995 25.3744L0.762574 14.2374ZM3 14.75H2V11.25H3V14.75Z" fill="black"/>
                                </svg>
                                <button class="btn me-auto">Previous Course</div>
                            </a>
                            <?php endif; ?>

                            <?php if($educationCourseNext): ?>
                            <a  href="<?php echo e($educationCourseNext); ?>" class="d-flex ms-auto ec-second-section-Next-text" style="cursor: pointer">
                                <div class="ms-auto">Next Course</div>
                                <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="9" height="20" viewBox="0 0 15 26" fill="none">
                                    <path d="M14.2374 14.2374C14.9209 13.554 14.9209 12.446 14.2374 11.7626L3.1005 0.625631C2.41709 -0.057786 1.30905 -0.057786 0.625631 0.625631C-0.057786 1.30905 -0.057786 2.41709 0.625631 3.1005L10.5251 13L0.625631 22.8995C-0.057786 23.5829 -0.057786 24.691 0.625631 25.3744C1.30905 26.0578 2.41709 26.0578 3.1005 25.3744L14.2374 14.2374ZM12 14.75H13V11.25H12V14.75Z" fill="black"/>
                                </svg>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/education/educationModule.blade.php ENDPATH**/ ?>