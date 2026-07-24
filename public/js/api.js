
export async function getCourses() {
    try {
        const response = await fetch('/api/courses');
        const { data } = await response.json();
        return data;
    } catch(e) {
        console.log('Error: ' + e);
    }
}

export async function saveCourses(id) {
    try {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const token = csrfMeta ? csrfMeta.getAttribute('content') : '';

        const response = await fetch(`/courses/${id}/save`, {
            method: 'POST',
            headers : {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            }
        });
        
        return await response.json();
    } catch(e) {
        console.log('Error saving course: ', e);
        return { success: false, message: 'حدث خطأ في الاتصال بالخادم.' };
    }
}