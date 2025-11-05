export default function findNearestSidebarMatch(path, navItems) {
    for (const item of navItems) {
        if (item.link && path.startsWith(item.link)) {
            return [{ name: item.name, link: item.link }];
        }

        if (item.links) {
            for (const sub of item.links) {
                if (path.startsWith(sub.link)) {
                    return [
                        { name: item.category, link: "" },
                        { name: sub.name, link: sub.link },
                    ];
                }
            }
        }
    }
    return [];
}