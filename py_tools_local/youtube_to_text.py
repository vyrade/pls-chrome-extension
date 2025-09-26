# from youtube_transcript_api import YouTubeTranscriptApi

# video_id= '1WEAJ-DFkHE'
# transcript_list = YouTubeTranscriptApi.list_transcripts(video_id)
# text = YouTubeTranscriptApi.get_transcript(video_id,languages=['en'])
# for txt in text:
#     print(txt['text'])



from youtube2text import Youtube2Text
converter = Youtube2Text()
text = converter.url2text("https://www.youtube.com/watch?v=Ad9Q8rM0Am0&t=114s")
print(text)