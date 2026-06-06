const SCROLL_SPEED = 218;
const IMG_INFIX = 'https://res.cloudinary.com/dizaldd1w/image/upload/'
console.log("Hello World");

const featuredCards = document.getElementById('featured-cards-body');
const leftArrow = document.getElementById('featured-cards-left-arrow');
const rightArrow = document.getElementById('featured-cards-right-arrow');

if (!featuredCards || !leftArrow || !rightArrow) {
    /* DOM incompleto (página diferente ou erro de markup): evita TypeError */
} else {
    function addFeaturedCard(cardImgSrc, cardTitleName, profileName, profileIconSrc, star) {
        const safeName = (n) =>
        typeof n === 'string' && /^[a-zA-Z0-9._-]+$/.test(n) ? n : null;
        const img = cardImgSrc;
        const prof = profileIconSrc;
        if (!img || !prof) return;

        const card = document.createElement('button');
        card.className = 'btn card flex-shrink-0 btn btn-featured-card card-style-aureon';

        const cardThumb = document.createElement('img');
        cardThumb.src = `${IMG_INFIX}${img}`;
        cardThumb.className = 'btn-featured-card-thumb card-img-top mt-2 rounded';

        const cardBody = document.createElement('div');
        cardBody.className =
            'card-body text-white d-flex px-2 py-0 flex-column justify-content-between';

        const cardTitle = document.createElement('p');
        cardTitle.className = 'card-title fs-6 line-clamp-card-2 text-start';
        cardTitle.textContent = cardTitleName;
        cardThumb.alt = String(cardTitleName).slice(0, 200);

        const cardInfo = document.createElement('div');
        cardInfo.className = 'btn-featured-card-bottom pb-2 d-flex justify-content-between';

        const cardProfile = document.createElement('a');
        cardProfile.className =
            'd-flex gap-1 align-items-center justify-content-center text-decoration-none';

        const cardProfileIcon = document.createElement('img');
        cardProfileIcon.className = 'my-0 py-0 rounded-pill img-fluid featured-card-prof-icon';
        cardProfileIcon.src = `${IMG_INFIX}${prof}`;
        cardProfileIcon.alt = 'AA';

        const cardNickname = document.createElement('p');
        cardNickname.textContent = profileName;
        cardNickname.className = 'text-white py-0 my-0';

        cardProfile.appendChild(cardProfileIcon);
        cardProfile.appendChild(cardNickname);

        const cardStar = document.createElement('p');
        cardStar.className = 'py-0 my-0';
        cardStar.appendChild(document.createTextNode(String(star) + ' '));
        
        const starIcon = document.createElement('span');
        starIcon.className = 'bi bi-star-fill';
        cardStar.appendChild(starIcon);

        cardInfo.appendChild(cardProfile);
        cardInfo.appendChild(cardStar);

        cardBody.appendChild(cardTitle);
        cardBody.appendChild(cardInfo);

        card.appendChild(cardThumb);
        card.appendChild(cardBody);

        featuredCards.appendChild(card);
    }

    for (let i = 0; i < 10; i++) {
        addFeaturedCard(
            'v1780186794/bed64db3-b73f-4dde-bb68-7bb493343491.png',
            'Universidade Ceuma (ou Uniceuma) é uma tradicional instituição de ensino superior particular com sede em São Luís, Maranhão, fundada em 1990',
            'ceumaofficial',
            'v1780186481/img-2026-05-30-21-14-40_gds2dk.png',
            '5.0'
        );
    }

    leftArrow.addEventListener('click', function () {
        featuredCards.scrollBy({ left: -SCROLL_SPEED, behavior: 'smooth' });
    });

    rightArrow.addEventListener('click', function () {
        featuredCards.scrollBy({ left: SCROLL_SPEED, behavior: 'smooth' });
    });
}
