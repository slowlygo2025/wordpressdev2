function ts_generate_set_cast_img(i){
    if (i in ts_downloaded_casts_images) return ts_downloaded_casts_images[i];
    return "";
}
function ts_get_all_casts_img(res){
    if (res && ts_to_download_casts_images.length) return ts_to_download_casts_images;
    var casts = res.casts;
    var results = [];
    if ( ! casts || casts.length < 1) return results;
    for(var i of casts){
        if ("character" in i){
            if ("image" in i.character && i.character.image) results.push(i.character.image);
        }
        if ("cast" in i){
            if ("image" in i.cast && i.cast.image) results.push(i.cast.image);
        }
    }
    ts_to_download_casts_images = results;
    return results;
}
function ts_generate_all_casts_image(res, index = 0, cb){
    var generate_cast_image = false;
    if (jQuery('input#ero_checkbox_ypih02dqxs').length){
        generate_cast_image = jQuery('input#ero_checkbox_ypih02dqxs').prop('checked');
    }
    if ( ! generate_cast_image) return cb(res);

    var images = ts_get_all_casts_img(res);

    if (index >= images.length) return cb(res);

    jQuery("button.sg-generate").html("Generating Images.. [" + index + "/" + images.length + "]");
    jQuery("button.sg-generate").attr('data-is-running', 1);

    var image = images[index];

    var ajax = {
        "action": ts_ae_gs_ajax_action,
        "token": ts_ae_gs_token,
        "file": image,
    };

    jQuery.post(ajaxurl, ajax)
    .done(function(a){
        if (a.error == 0 && a.msg){
            ts_downloaded_casts_images[image] = a.msg;
        }
        return ts_generate_all_casts_image(res, index+1, cb);
    })
    .fail(function(){
        return ts_generate_all_casts_image(res, index+1, cb);
    });


}

jQuery('button.sg-generate').on('click', function(){
    if (jQuery("button.sg-generate").attr('data-is-running') == "1") return;
    jQuery("button.sg-generate").html("Loading..");
    jQuery("button.sg-generate").attr('data-is-running', 1);
    var generate_cast_image = false;
    if (jQuery('input#ero_checkbox_ypih02dqxs').length){
        generate_cast_image = jQuery('input#ero_checkbox_ypih02dqxs').prop('checked');
    }
    var input = jQuery('#ero_series_generate').val().trim();
    if ( ! input) {
        jQuery("button.sg-generate").html("Generate");
        jQuery("button.sg-generate").attr('data-is-running', "");
        return;
    }
    var url = "https://api.themesia.com/myanimelist/";
    jQuery.getJSON(url, {"id": input})
    .done(function(json){
        if (typeof(json) !== typeof({})) return console.log("Invalid data received");
        if (json === null) return console.log("Invalid data received");
        if (jQuery("#content-html").length) jQuery("#content-html").trigger('click');
        ts_generate_all_casts_image(json, 0, function(data){
            if (data.name && jQuery("input#title").length){
                jQuery("input#title").val(data.name);
                jQuery("label#title-prompt-text").addClass('screen-reader-text');
            }
    
            if (data.synopsis && jQuery('textarea#content').length){
                jQuery('textarea#content').val(data.synopsis);
            }
    
            if (data.genres && jQuery('input#new-tag-genres').length){
                jQuery('input#new-tag-genres').val(data.genres);
                jQuery('input#new-tag-genres').siblings('input.tagadd').trigger('click');
            }
            if (data.studios && jQuery('input#new-tag-studio').length){
                jQuery('input#new-tag-studio').val(data.studios);
                jQuery('input#new-tag-studio').siblings('input.tagadd').trigger('click');
            }
            if (data.premiered && jQuery('input#new-tag-season').length){
                jQuery('input#new-tag-season').val(data.premiered);
                jQuery('input#new-tag-season').siblings('input.tagadd').trigger('click');
            }
            if (data.staff && data.staff.length > 0 && "name" in data.staff[0] && data.staff[0].name && jQuery('input#new-tag-director').length){
                var director = [];
                for(var i of data.staff){
                    var position = i.position.split(',');
                    for(var i2 of position){
                        var i2 = i2.trim().toLowerCase();
                        if (i2 === "director") director.push(i.name.replace(/\,/gi, ''));
                        break;
                    }
                }
                if (director.length > 0){
                    jQuery('input#new-tag-director').val(director.join(', '));
                    jQuery('input#new-tag-director').siblings('input.tagadd').trigger('click');
                }
            }
            if (data.casts && data.casts.length > 0 && jQuery('input#new-tag-cast').length){
                var casts = [];
                for(var i of data.casts){
                    if ( ! "cast" in i) continue;
                    if ( ! i.cast) continue;
                    if ( ! "name" in i.cast) continue;
                    if ( ! i.cast.name) continue;
                    var castname = i.cast.name.replace(/\,/gi, '');
                    casts.push(castname);
                }
                if (casts.length > 0){
                    jQuery('input#new-tag-cast').val(casts.join(', '));
                    jQuery('input#new-tag-cast').siblings('input.tagadd').trigger('click');
                }
            }
    
            //characters and voice actors
            if (data.casts && data.casts.length && jQuery('#casts').length && jQuery("#casts").find('.rwmb-button.button-primary.add-clone').length){
                var castel = jQuery('#casts');
                for(var c in data.casts){
                    var cast_item = data.casts[c];
                    castel.find('.rwmb-button.button-primary.add-clone').trigger('click');
                    var insertel = castel.find('.rwmb-clone.rwmb-group-clone.rwmb-sort-clone').get(c);
                    if ( ! insertel) continue;
                    insertel = jQuery(insertel);
                    //charname
                    if (cast_item.character.name){
                        insertel.find(".ts-casts-char-name").val(cast_item.character.name);
                    }
                    if (generate_cast_image && cast_item.character.image){
                        insertel.find(".ts-casts-char-image").val(ts_generate_set_cast_img(cast_item.character.image));
                    }
                    if (cast_item.character.role){
                        insertel.find(".ts-casts-char-role").val(cast_item.character.role);
                    }
                    if (cast_item.cast.name){
                        insertel.find(".ts-casts-va-name").val(cast_item.cast.name);
                    }
                    if (generate_cast_image && cast_item.cast.image){
                        insertel.find(".ts-casts-va-image").val(ts_generate_set_cast_img(cast_item.cast.image));
                    }
                    if (cast_item.cast.role){
                        insertel.find(".ts-casts-va-role").val(cast_item.cast.role);
                    }
                }
            }
    
            if (data.alternatives && jQuery("input#ero_lang").length){
                jQuery("input#ero_alt").val(data.alternatives);
            }
            if (data.alternative_titles && jQuery("input#ero_japanese").length){
                jQuery("input#ero_japanese").val(data.alternative_titles);
            }
            if (data.aired && jQuery("input#ero_tayang").length){
                jQuery("input#ero_tayang").val(data.aired);
            }
            if (data.score && jQuery("input#ero_skor").length){
                jQuery("input#ero_skor").val(data.score);
            }
            if (data.episodes && jQuery("input#ero_episode").length){
                jQuery("input#ero_episode").val(data.episodes);
            }
            if (data.image && jQuery("input#ero_image").length){
                jQuery("input#ero_image").val(data.image);
            }
            if (data.duration && jQuery("input#ero_durasi").length){
                jQuery("input#ero_durasi").val(data.duration);
            }
            if (data.type){
                var atype = "";
                if (["OVA", "ONA", "TV", "Movie", "Special", "Music"].indexOf(data.type) !== -1) atype = data.type;
                if (atype) jQuery('select#ero_type option[value="' + atype + '"]').attr('selected','selected');
            }
            if (data.status){
                var astatus = "";
                if (data.status === "Finished Airing") astatus = "Completed";
                if (data.status === "Currently Airing") astatus = "Ongoing";
                if (data.status.toLowerCase() === "not yet aired") astatus = "Upcoming";
                if (astatus) {
                    jQuery('select#ero_status option[value="' + astatus + '"]').attr('selected','selected');
                }
            }
            
    
            jQuery("button.sg-generate").html("Generate");
            jQuery("button.sg-generate").attr('data-is-running', "");
            setTimeout(function(){
                jQuery("input#title").get(0).scrollIntoView({behavior: "smooth", block: "end", inline: "nearest"});
            }, 100);
        });
        

    })
    .fail(function(){
        console.log('API server error!');
        jQuery("button.sg-generate").attr('data-is-running', "");
        jQuery("button.sg-generate").html("Generate");
    });
});
jQuery(document).ready(function(){
    var postStatus = jQuery('input#original_post_status').val();
    if (postStatus != 'auto-draft'){
        jQuery('#autogenerateimgcat').hide();
    }
});