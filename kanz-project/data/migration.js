const fs = require('fs');

const oldData = {
  "works": [
    { "id": "reading_book", "title": "قراءة الكتب النافعة", "icon": "📚", "trigger": "عند فتح كتاب" },
    { "id": "sleep", "title": "النوم", "icon": "🌙", "trigger": "عند وضع الرأس على الوسادة" },
    { "id": "wakeup", "title": "الاستيقاظ من النوم", "icon": "☀️", "trigger": "عند فتح العينين" },
    { "id": "wudu", "title": "الوضوء والطهارة", "icon": "💧", "trigger": "عند البدء بالوضوء" },
    { "id": "eating_drinking", "title": "الأكل والشرب", "icon": "🍽️", "trigger": "عند الجلوس للمائدة" },
    { "id": "clothes_adornment", "title": "اللباس والزينة", "icon": "👕", "trigger": "عند لبس الثياب" },
    { "id": "sports_body", "title": "الرياضة والعناية بالبدن", "icon": "💪", "trigger": "عند بدء التمرين" },
    { "id": "recreation", "title": "الترويح عن النفس والنزهة", "icon": "🎡", "trigger": "في أوقات الراحة والإجازة" },
    { "id": "personal_hygiene", "title": "النظافة الشخصية", "icon": "🚿", "trigger": "عند الاغتسال أو التطيب" },
    { "id": "family_marriage", "title": "الزواج وتربية الأبناء", "icon": "👨‍👩‍👧‍👦", "trigger": "في التعامل مع الأهل" },
    { "id": "parents_kinship", "title": "بر الوالدين وصلة الرحم", "icon": "👴", "trigger": "عند زيارة الوالدين" },
    { "id": "housework", "title": "أعمال المنزل", "icon": "🧹", "trigger": "عند التنظيف والترتيب" },
    { "id": "shopping", "title": "التسوق والإنفاق", "icon": "🛒", "trigger": "عند دخول السوق" },
    { "id": "financial_transactions", "title": "البيع والشراء والمعاملات", "icon": "💰", "trigger": "عند البيع والشراء" },
    { "id": "social_relations", "title": "التعامل مع الناس", "icon": "🤝", "trigger": "عند لقاء الناس" },
    { "id": "hosting_guests", "title": "استقبال الضيوف", "icon": "☕", "trigger": "عند دخول الضيف" },
    { "id": "work_job", "title": "العمل والوظيفة", "icon": "💼", "trigger": "عند الخروج للعمل" },
    { "id": "study", "title": "الدراسة وطلب العلم", "icon": "📝", "trigger": "عند المذاكرة" },
    { "id": "commuting", "title": "المواصلات والقيادة", "icon": "🚗", "trigger": "عند ركوب السيارة" },
    { "id": "waiting_time", "title": "أوقات الانتظار", "icon": "⏳", "trigger": "في قاعات الانتظار" },
    { "id": "social_media", "title": "تصفح الإنترنت والهاتف", "icon": "📱", "trigger": "عند فتح الهاتف" },
    { "id": "salah", "title": "الصلاة", "icon": "🕌", "trigger": "عند سماع الأذان" },
    { "id": "quran", "title": "تلاوة القرآن", "icon": "📖", "trigger": "عند فتح المصحف" },
    { "id": "fasting", "title": "الصيام", "icon": "🥣", "trigger": "عند السحور أو الإفطار" },
    { "id": "dhikr", "title": "الذكر والاستغفار", "icon": "📿", "trigger": "في كل وقت" },
    { "id": "sick_visit", "title": "زيارة المريض", "icon": "🏥", "trigger": "عند عيادة مريض" },
    { "id": "alternative_intentions", "title": "تجارة العاجز (النية البديلة)", "icon": "♿", "trigger": "عند العجز عن العمل" },
    { "id": "continuous_intentions", "title": "النية الجارية", "icon": "🌱", "trigger": "نية العمر كله" }
  ],
  "intentions": [
    { "workId": "reading_book", "title": "نية رفع الجهل", "description": "طلب العلم النافع لرفع الجهل واستنارة البصيرة.", "weight": 2, "evidence": "«مَنْ سَلَكَ طَرِيقًا يَلْتَمِسُ فِيهِ عِلْمًا...»" },
    { "workId": "reading_book", "title": "نية طبابة القلب", "description": "إصلاح القلب وتطهيره من الرياء والغفلة.", "weight": 3, "evidence": "«أَلَا وَإِنَّ فِي الْجَسَدِ مُضْغَةً...»" },
    { "workId": "reading_book", "title": "نية العمل بالعلم", "description": "العزم على التطبيق وعدم الاكتفاء بالمتعة النظرية.", "weight": 2, "evidence": "﴿الَّذِينَ يَسْتَمِعُونَ الْقَوْلَ فَيَتَّبِعُونَ أَحْسَنَهُ﴾" },
    
    { "workId": "sleep", "title": "نية التقوي على الطاعة", "description": "إراحة البدن لتجديد الطاقة للعبادة غداً.", "weight": 2, "evidence": "«أَحْتَسِبُ نَوْمَتِي كَمَا أَحْتَسِبُ قَوْمَتِي»" },
    { "workId": "sleep", "title": "نية قيام الليل", "description": "العزم على القيام، فإن غلبتني عيني كُتب لي ما نويت.", "weight": 3, "evidence": "«مَنْ أَتَى فِرَاشَهُ وَهُوَ يَنْوِي أَنْ يَقُومَ...»" },
    { "workId": "sleep", "title": "نية كف الشر", "description": "حبس الجوارح عن المعاصي وكف الشر عن الناس.", "weight": 1, "evidence": "«تَكُفُّ شَرَّكَ عَنِ النَّاسِ فَإِنَّهَا صَدَقَةٌ»" },

    { "workId": "wakeup", "title": "نية البعث الجديد", "description": "شكر الله على رد الروح والعزم على استثمار اليوم.", "weight": 2, "evidence": "«الْحَمْدُ لِلَّهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا»" },
    { "workId": "wakeup", "title": "نية فك العُقَد", "description": "كسر قيود الشيطان بذكر الله لاستقبال اليوم بنشاط.", "weight": 2, "evidence": "«فَإِنِ اسْتَيْقَظَ فَذَكَرَ اللَّهَ انْحَلَّتْ عُقْدَةٌ»" },

    { "workId": "wudu", "title": "نية امتثال الأمر", "description": "التطهر للوقوف بين يدي الله وتكفير الذنوب.", "weight": 2, "evidence": "«مَنْ تَوَضَّأَ... خَرَجَتْ خَطَايَاهُ مِنْ جَسَدِهِ»" },
    { "workId": "wudu", "title": "نية سيماء النور", "description": "بياض الوجه والأطراف يوم القيامة.", "weight": 1, "evidence": "«يُدْعَوْنَ يَوْمَ الْقِيَامَةِ غُرًّا مُحَجَّلِينَ»" },

    { "workId": "eating_drinking", "title": "نية وقود الطاعة", "description": "التقوي بالجسد على الطاعة وخدمة الدين.", "weight": 2, "evidence": "«الْمُؤْمِنُ الْقَوِيُّ خَيْرٌ...»" },
    { "workId": "eating_drinking", "title": "نية استجلاب الرضا", "description": "حمد الله على النعمة لاستجلاب رضاه.", "weight": 1, "evidence": "«إِنَّ اللَّهَ لَيَرْضَى عَنِ الْعَبْدِ...»" },

    { "workId": "work_job", "title": "نية التعفف", "description": "كفاية النفس والأهل عن السؤال.", "weight": 3, "evidence": "«فَهُوَ فِي سَبِيلِ اللَّهِ»" },
    { "workId": "work_job", "title": "نية الإحسان", "description": "إتقان العمل ومراقبة الله.", "weight": 2, "evidence": "«إِنَّ اللَّهَ كَتَبَ الْإِحْسَانَ عَلَى كُلِّ شَيْءٍ»" },

    { "workId": "social_relations", "title": "نية السرور", "description": "الابتسامة في وجوه الناس صدقة.", "weight": 1, "evidence": "«تَبَسُّمُكَ فِي وَجْهِ أَخِيكَ لَكَ صَدَقَةٌ»" },
    { "workId": "social_relations", "title": "نية المعية", "description": "قضاء حوائج الناس ليكون الله في حاجتي.", "weight": 3, "evidence": "«كَانَ اللَّهُ فِي حَاجَتِهِ»" }
  ]
};

// Transform
const newData = oldData.works.map(cat => {
  const subs = oldData.intentions.filter(i => i.workId === cat.id).map((sub, idx) => ({
    id: `sub_${cat.id}_${idx + 1}`,
    text: sub.title,
    desc: sub.description,
    evidence: sub.evidence,
    weight: sub.weight
  }));

  return {
    id: `INT_${cat.id.toUpperCase()}`,
    title: cat.title,
    description: cat.shortDescription || cat.title,
    icon: cat.icon,
    trigger: cat.trigger,
    intentions: subs
  };
});

fs.writeFileSync('kanz-project/data/intentions.json', JSON.stringify(newData, null, 2));
console.log('Migration Complete: ' + newData.length + ' Categories Created.');
